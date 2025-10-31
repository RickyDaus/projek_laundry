<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Outlet;
use App\Models\Package;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Buat outlet sample
        $outlet = Outlet::firstOrCreate([
            'name' => 'Outlet Pusat',
            'address' => 'Jl. Raya No. 123, Jakarta'
        ]);

        // Buat package sample
        $package1 = Package::firstOrCreate([
            'name' => 'Cuci Kering',
            'price' => 5000,
            'type' => 'regular',
            'description' => 'Cuci kering biasa'
        ]);

        $package2 = Package::firstOrCreate([
            'name' => 'Cuci Setrika',
            'price' => 8000,
            'type' => 'premium',
            'description' => 'Cuci + setrika'
        ]);

        $package3 = Package::firstOrCreate([
            'name' => 'Express',
            'price' => 12000,
            'type' => 'express',
            'description' => 'Layanan express 1 hari'
        ]);

        // Buat customer sample
        $customer1 = Customer::firstOrCreate([
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'address' => 'Jl. Merpati No. 10',
            'email' => 'budi@example.com'
        ]);

        $customer2 = Customer::firstOrCreate([
            'name' => 'Siti Rahayu',
            'phone' => '08123456790',
            'address' => 'Jl. Melati No. 15',
            'email' => 'siti@example.com'
        ]);

        $customer3 = Customer::firstOrCreate([
            'name' => 'Ahmad Wijaya',
            'phone' => '08123456791',
            'address' => 'Jl. Anggrek No. 20',
            'email' => 'ahmad@example.com'
        ]);

        // Buat transaction sample
        $transaction1 = Transaction::create([
            'customer_id' => $customer1->id,
            'outlet_id' => $outlet->id,
            'status' => 'done',
            'is_paid' => true,
            'total' => 15000
        ]);

        $transaction2 = Transaction::create([
            'customer_id' => $customer2->id,
            'outlet_id' => $outlet->id,
            'status' => 'processing',
            'is_paid' => false,
            'total' => 24000
        ]);

        $transaction3 = Transaction::create([
            'customer_id' => $customer3->id,
            'outlet_id' => $outlet->id,
            'status' => 'received',
            'is_paid' => true,
            'total' => 8000
        ]);

        // Buat transaction items
        TransactionItem::create([
            'transaction_id' => $transaction1->id,
            'package_id' => $package1->id,
            'qty' => 2,
            'price' => 5000,
            'subtotal' => 10000
        ]);

        TransactionItem::create([
            'transaction_id' => $transaction1->id,
            'package_id' => $package2->id,
            'qty' => 1,
            'price' => 8000,
            'subtotal' => 5000
        ]);

        TransactionItem::create([
            'transaction_id' => $transaction2->id,
            'package_id' => $package2->id,
            'qty' => 3,
            'price' => 8000,
            'subtotal' => 24000
        ]);

        TransactionItem::create([
            'transaction_id' => $transaction3->id,
            'package_id' => $package1->id,
            'qty' => 1,
            'price' => 5000,
            'subtotal' => 5000
        ]);

        TransactionItem::create([
            'transaction_id' => $transaction3->id,
            'package_id' => $package3->id,
            'qty' => 1,
            'price' => 12000,
            'subtotal' => 3000
        ]);

        $this->command->info('Sample data created successfully!');
    }
}