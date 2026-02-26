<?php

namespace Database\Seeders;

use App\Enums\ContractStatus;
use App\Models\Contract;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContractSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         Contract::create([
            'tenant_id' => 1,
            'unit_name' => 'Unit A',
            'customer_name' => 'Ahmed Ali',
            'rent_amount' => 10000,
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(11),
            'status' => ContractStatus::Active,
        ]);
    }
}
