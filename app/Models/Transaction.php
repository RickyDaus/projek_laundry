<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'outlet_id',
        'status',
        'status_payment',
        'total',
    ];

    // relasi ke Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // relasi ke Outlet
    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    // relasi ke TransactionItem
    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
