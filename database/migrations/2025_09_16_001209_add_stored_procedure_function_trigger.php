<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // DROP dulu biar tidak bentrok saat migrate:fresh
        DB::unprepared("DROP FUNCTION IF EXISTS get_transaction_total");
        DB::unprepared("DROP PROCEDURE IF EXISTS report_transactions");
        DB::unprepared("DROP TRIGGER IF EXISTS after_transaction_insert");

        // ✅ FUNCTION: hitung total transaksi
        DB::unprepared("
            CREATE FUNCTION get_transaction_total(trx_id INT) RETURNS DECIMAL(12,2)
            DETERMINISTIC
            BEGIN
                DECLARE total DECIMAL(12,2);
                SELECT SUM(subtotal) INTO total 
                FROM transaction_items 
                WHERE transaction_id = trx_id;
                RETURN IFNULL(total, 0);
            END
        ");

        // ✅ PROCEDURE: laporan transaksi
        DB::unprepared("
            CREATE PROCEDURE report_transactions(IN start_date DATE, IN end_date DATE)
            BEGIN
                SELECT t.id, c.name AS customer, o.name AS outlet, 
                       t.total, t.status, t.created_at
                FROM transactions t
                JOIN customers c ON t.customer_id = c.id
                JOIN outlets o ON t.outlet_id = o.id
                WHERE DATE(t.created_at) BETWEEN start_date AND end_date
                ORDER BY t.created_at DESC;
            END
        ");

        // ✅ TRIGGER: catat log setelah insert transaksi
        DB::unprepared("
            CREATE TRIGGER after_transaction_insert
            AFTER INSERT ON transactions
            FOR EACH ROW
            BEGIN
                INSERT INTO activity_logs (user_id, action, module, description, created_at, updated_at)
                VALUES (
                    NULL, 
                    'create', 
                    'Transaction',
                    CONCAT('Transaksi baru ID ', NEW.id, ' total Rp ', NEW.total),
                    NOW(), NOW()
                );
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP FUNCTION IF EXISTS get_transaction_total");
        DB::unprepared("DROP PROCEDURE IF EXISTS report_transactions");
        DB::unprepared("DROP TRIGGER IF EXISTS after_transaction_insert");
    }
};
