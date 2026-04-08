<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Sale;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function generatePdf(Request $request)
    {
        $request->validate([
            'report_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'sort_by' => 'nullable|string'
        ]);

        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        
        // Fetch sales data
        $sales = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->with(['saleItems', 'user'])
            ->get();
        
        // Group by date for the report
        $reportData = [];
        $totalSales = 0;
        $totalTransactions = 0;
        $paymentMethods = [
            'cash' => 0,
            'card' => 0,
            'digital' => 0,
            'other' => 0
        ];
        
        foreach ($sales as $sale) {
            $date = $sale->created_at->format('Y-m-d');
            
            if (!isset($reportData[$date])) {
                $reportData[$date] = [
                    'date' => Carbon::parse($date)->format('m/d/Y'),
                    'transactions' => 0,
                    'total_sales' => 0,
                    'cash' => 0,
                    'card' => 0,
                    'digital' => 0,
                    'other' => 0
                ];
            }
            
            $reportData[$date]['transactions']++;
            $reportData[$date]['total_sales'] += (float) $sale->total;
            
            // Map payment methods - handle variations
            $paymentMethod = strtolower($sale->payment_method ?? 'cash');
            if (in_array($paymentMethod, ['cash'])) {
                $reportData[$date]['cash'] += (float) $sale->total;
                $paymentMethods['cash'] += (float) $sale->total;
            } elseif (in_array($paymentMethod, ['card', 'credit', 'debit'])) {
                $reportData[$date]['card'] += (float) $sale->total;
                $paymentMethods['card'] += (float) $sale->total;
            } elseif (in_array($paymentMethod, ['digital', 'digital payment'])) {
                $reportData[$date]['digital'] += (float) $sale->total;
                $paymentMethods['digital'] += (float) $sale->total;
            } else {
                $reportData[$date]['other'] += (float) $sale->total;
                $paymentMethods['other'] += (float) $sale->total;
            }
            
            $totalSales += (float) $sale->total;
            $totalTransactions++;
        }
        
        // Sort data
        if ($request->sort_by === 'date_asc') {
            ksort($reportData);
        } else {
            krsort($reportData);
        }
        
        // Calculate summary statistics
        $summary = [
            'total_sales' => $totalSales,
            'total_transactions' => $totalTransactions,
            'average_transaction' => $totalTransactions > 0 ? $totalSales / $totalTransactions : 0,
            'cash_sales' => $paymentMethods['cash'],
            'card_sales' => $paymentMethods['card'],
            'digital_sales' => $paymentMethods['digital'],
            'other_sales' => $paymentMethods['other'],
            'cash_percentage' => $totalSales > 0 ? ($paymentMethods['cash'] / $totalSales) * 100 : 0,
            'card_percentage' => $totalSales > 0 ? ($paymentMethods['card'] / $totalSales) * 100 : 0,
            'digital_percentage' => $totalSales > 0 ? ($paymentMethods['digital'] / $totalSales) * 100 : 0,
            'other_percentage' => $totalSales > 0 ? ($paymentMethods['other'] / $totalSales) * 100 : 0,
        ];
        
        // Prepare data for PDF
        $data = [
            'title' => 'Sales Report',
            'report_type' => ucfirst($request->report_type) . ' Sales Report',
            'start_date' => $startDate->format('M d, Y'),
            'end_date' => $endDate->format('M d, Y'),
            'generated_at' => now()->format('M d, Y H:i:s'),
            'generated_by' => auth()->user()->name ?? 'System',
            'report_data' => array_values($reportData),
            'summary' => $summary
        ];
        
        // Generate PDF
        $pdf = Pdf::loadView('reports.pdf.sales-report', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Return PDF download
        return $pdf->download('sales_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf');
    }
}