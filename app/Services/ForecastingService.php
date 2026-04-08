<?php

namespace App\Services;

use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class ForecastingService
{
    /**
     * Path to the Python forecasting service
     */
    private string $pythonScriptPath;
    
    /**
     * Minimum data points required for forecasting
     */
    private int $minDataPoints = 10;
    
    /**
     * Default forecast period in days
     */
    private int $defaultForecastDays = 30;
    
    public function __construct()
    {
        $this->pythonScriptPath = base_path('forecasting_service/arima_forecaster.py');
    }
    
    /**
     * Get historical sales data for an inventory item
     *
     * @param int $inventoryId
     * @param int $lookbackDays
     * @return array
     */
    public function getHistoricalSalesData(int $inventoryId, int $lookbackDays = 90): array
    {
        $startDate = Carbon::now()->subDays($lookbackDays);
        
        $sales = SaleItem::where('inventory_id', $inventoryId)
            ->where('created_at', '>=', $startDate)
            ->orderBy('created_at', 'asc')
            ->get(['created_at', 'quantity']);
        
        $data = [];
        foreach ($sales as $sale) {
            $data[] = [
                'date' => $sale->created_at->format('Y-m-d'),
                'quantity' => (int) $sale->quantity
            ];
        }
        
        return $data;
    }
    
    /**
     * Generate ARIMA forecast for an inventory item
     *
     * @param int $inventoryId
     * @param int $forecastDays
     * @param int|null $currentStock
     * @param int $minimumStock
     * @return array
     */
    public function forecast(int $inventoryId, int $forecastDays = null, ?int $currentStock = null, int $minimumStock = 0): array
    {
        if ($forecastDays === null) {
            $forecastDays = $this->defaultForecastDays;
        }
        
        try {
            // Get historical sales data
            $salesData = $this->getHistoricalSalesData($inventoryId);
            
            // Check if we have enough data
            if (count($salesData) < $this->minDataPoints) {
                return [
                    'success' => false,
                    'error' => "Insufficient historical data for forecasting. Need at least {$this->minDataPoints} data points, got " . count($salesData),
                    'data_points' => count($salesData)
                ];
            }
            
            // Prepare input for Python service
            $inputData = [
                'operation' => 'forecast',
                'sales_data' => $salesData,
                'forecast_days' => $forecastDays
            ];
            
            if ($currentStock !== null) {
                $inputData['current_stock'] = $currentStock;
                $inputData['minimum_stock'] = $minimumStock;
            }
            
            // Run Python forecasting service
            $result = $this->runPythonScript(json_encode($inputData));
            
            // Parse result
            $forecastResult = json_decode($result, true);
            
            if (!$forecastResult) {
                throw new \Exception('Failed to parse Python service response');
            }
            
            return $forecastResult;
            
        } catch (\Exception $e) {
            Log::error('Forecasting error', [
                'inventory_id' => $inventoryId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'error' => 'Forecasting failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Run the Python forecasting script
     *
     * @param string $inputJson
     * @return string
     * @throws ProcessFailedException
     */
    private function runPythonScript(string $inputJson): string
    {
        // Check if Python script exists
        if (!file_exists($this->pythonScriptPath)) {
            throw new \Exception("Python script not found at: {$this->pythonScriptPath}");
        }
        
        // Determine Python command
        $pythonCommand = $this->findPythonCommand();
        
        // Create process
        $process = new Process([
            $pythonCommand,
            $this->pythonScriptPath
        ]);
        
        $process->setInput($inputJson);
        $process->setTimeout(300); // 5 minutes timeout
        $process->run();
        
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        
        return $process->getOutput();
    }
    
    /**
     * Find the Python command to use
     *
     * @return string
     */
    private function findPythonCommand(): string
    {
        // Try different Python commands
        $possibleCommands = ['python3', 'python'];
        
        foreach ($possibleCommands as $cmd) {
            $process = new Process([$cmd, '--version']);
            $process->run();
            
            if ($process->isSuccessful()) {
                return $cmd;
            }
        }
        
        throw new \Exception('Python is not installed or not found in PATH');
    }
    
    /**
     * Batch forecast for multiple inventory items
     *
     * @param array $inventoryIds
     * @param int $forecastDays
     * @return array
     */
    public function batchForecast(array $inventoryIds, int $forecastDays = 30): array
    {
        $results = [];
        
        foreach ($inventoryIds as $inventoryId) {
            $results[$inventoryId] = $this->forecast($inventoryId, $forecastDays);
        }
        
        return $results;
    }
    
    /**
     * Get forecast summary statistics
     *
     * @param int $lookbackDays
     * @return array
     */
    public function getForecastSummary(int $lookbackDays = 30): array
    {
        $totalItems = SaleItem::distinct('inventory_id')->count();
        $itemsWithEnoughData = 0;
        
        // This is a simplified check - in production, you'd want to optimize this
        $allSales = SaleItem::where('created_at', '>=', Carbon::now()->subDays($lookbackDays))
            ->selectRaw('inventory_id, COUNT(*) as sales_count')
            ->groupBy('inventory_id')
            ->having('sales_count', '>=', $this->minDataPoints)
            ->count();
        
        return [
            'total_items' => $totalItems,
            'items_with_enough_data' => $allSales,
            'forecast_capability' => round(($allSales / max($totalItems, 1)) * 100, 2)
        ];
    }
}

