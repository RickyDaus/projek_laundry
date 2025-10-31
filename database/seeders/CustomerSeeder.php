<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'address' => 'Jl. Merpati No. 10',
            'email' => 'budi@example.com',
        ]);

        Customer::create([
            'name' => 'Siti Aminah',
            'phone' => '08198765432',
            'address' => 'Jl. Kenanga No. 5',
            'email' => 'siti@example.com',
        ]);
    }
}
