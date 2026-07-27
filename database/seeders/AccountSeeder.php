<?php

namespace Database\Seeders;

use App\Models\Finance\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::updateOrCreate(
            ['name' => 'Cash'],
            [
                'account_number' => 'CASH001',
                'balance' => 0,
                'currency' => 'USD',
                'is_active' => true,
            ]
        );

        Account::updateOrCreate(
            ['name' => 'Bank Account'],
            [
                'account_number' => 'BANK001',
                'bank_name' => 'Default Bank',
                'balance' => 0,
                'currency' => 'USD',
                'is_active' => true,
            ]
        );
    }
}
