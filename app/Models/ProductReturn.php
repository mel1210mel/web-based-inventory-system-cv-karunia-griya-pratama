<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'quantity',
        'reason',
        'return_date',
        'supplier_user_id',
        'customer_id', // ✅ DITAMBAHKAN agar bisa mass-assignment saat retur dari customer
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function supplierUser()
    {
        return $this->belongsTo(User::class, 'supplier_user_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
