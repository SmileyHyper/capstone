<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CashierUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@jeannelsstore.com',
            'password' => Hash::make('cashier123'),
            'email_verified_at' => now(),
            'role' => 'cashier',
        ]);

        $this->command->info('Cashier user created successfully!');
        $this->command->info('Email: cashier@jeannelsstore.com');
        $this->command->info('Password: cashier123');
    }
}
