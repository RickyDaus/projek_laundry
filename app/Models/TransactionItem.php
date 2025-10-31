<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'package_id',
        'qty',
        'price',
        'subtotal',
    ];

    // relasi ke Transaction
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    // relasi ke Package
    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
}
