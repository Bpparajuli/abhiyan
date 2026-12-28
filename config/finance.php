<?php

return [
    'base_currency' => env('APP_CURRENCY', 'USD'),
    'currency_symbol' => env('APP_CURRENCY_SYMBOL', '$'),
    'tax_rate' => (float) env('FINANCE_TAX_RATE', 0.13),
    'invoice_due_days' => (int) env('FINANCE_INVOICE_DUE_DAYS', 7),
    'quote_valid_days' => (int) env('FINANCE_QUOTE_VALID_DAYS', 14),
    'transaction_categories' => [
        'booking_payment' => 'Booking Payment',
        'refund' => 'Refund',
        'supplier_payment' => 'Supplier Payment',
        'salary' => 'Salary & Wages',
        'commission' => 'Commission',
        'operational' => 'Operational Expense',
        'marketing' => 'Marketing',
        'tax' => 'Tax / VAT',
        'other' => 'Other',
    ],
    'company' => [
        'name' => env('COMPANY_NAME', 'Abhiyan Travel Agency'),
        'address' => env('COMPANY_ADDRESS', 'Kathmandu, Nepal'),
        'email' => env('COMPANY_EMAIL', 'info@abhiyan.com'),
        'phone' => env('COMPANY_PHONE', '+977 1 1234567'),
        'pan_vat' => env('COMPANY_PAN_VAT', ''),
    ],
];
