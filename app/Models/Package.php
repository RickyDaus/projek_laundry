<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'type',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'package_id');
    }
}
