<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Outlet;
use App\Models\Package;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama jika ada (dengan urutan yang benar)
        TransactionItem::query()->delete();
        Transaction::query()->delete();
        Customer::query()->delete();
        Outlet::query()->delete();
        Package::query()->delete();

        // Buat outlet
        $outlet = Outlet::create([
            'name' => 'Outlet Test',
            'address' => 'Jl. Test No. 123'
        ]);

        // Buat package
        $package1 = Package::create([
            'name' => 'Cuci Kering',
            'price' => 5000,
            'type' => 'regular',
            'description' => 'Cuci kering biasa'
        ]);

        $package2 = Package::create([
            'name' => 'Cuci Setrika',
            'price' => 8000,
            'type' => 'premium',
            'description' => 'Cuci + setrika'
        ]);

        // Buat customer
        $customer1 = Customer::create([
            'name' => 'John Doe',
            'phone' => '08123456789',
            'address' => 'Jl. Test No. 1',
            'email' => 'john@test.com'
        ]);

        $customer2 = Customer::create([
            'name' => 'Jane Smith',
            'phone' => '08123456790',
            'address' => 'Jl. Test No. 2',
            'email' => 'jane@test.com'
        ]);

        // Buat transaction
        $transaction1 = Transaction::create([
            'customer_id' => $customer1->id,
            'outlet_id' => $outlet->id,
            'status' => 'done',
            'status_payment' => 'lunas',
            'total' => 15000
        ]);

        $transaction2 = Transaction::create([
            'customer_id' => $customer2->id,
            'outlet_id' => $outlet->id,
            'status' => 'processing',
            'status_payment' => 'belum_dibayar',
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
            'package_id' => $package1->id,
            'qty' => 1,
            'price' => 5000,
            'subtotal' => 5000
        ]);

        $this->command->info('Test data created successfully!');
        $this->command->info('Transactions: ' . Transaction::count());
        $this->command->info('Customers: ' . Customer::count());
        $this->command->info('Outlets: ' . Outlet::count());
    }
}
