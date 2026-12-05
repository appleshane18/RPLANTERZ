<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Registered taxpayer / books-of-accounts header
    |--------------------------------------------------------------------------
    | Used across Journal, Ledger, Trial Balance, Financial Statements, and BIR
    | reference forms. Update these to match the business BIR registration.
    */
    'registered_name' => env('COMPANY_REGISTERED_NAME', 'RBS Planterz Agri-Supply'),
    'trade_name' => env('COMPANY_TRADE_NAME', 'RPLANTERZ'),
    'tin' => env('COMPANY_TIN', '000-000-000-000'),
    'rdo_code' => env('COMPANY_RDO', '107'),
    'address' => env('COMPANY_ADDRESS', 'Kabacan and M\'lang, Cotabato, Philippines'),
    'zip' => env('COMPANY_ZIP', '9407'),
    'line_of_business' => env('COMPANY_LINE', 'Agricultural supplies retail'),
    'registration_type' => env('COMPANY_REG_TYPE', 'Non-VAT'),
    'owner_name' => env('COMPANY_OWNER_NAME', 'Owner'),
    'percentage_tax_rate' => (float) env('COMPANY_PERCENTAGE_TAX_RATE', 0.03),
    'percentage_tax_atc' => env('COMPANY_PERCENTAGE_TAX_ATC', 'PT 010'),
];
