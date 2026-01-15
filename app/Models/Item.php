<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'name',
        'unit',
        'weight',
        'price',
        'stok',
        'stok_minimum', // kalau ini juga ada
        'sku',
        'supplier_user_id', // ✅ WAJIB ADA
    ];

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class);
    }

    public function supplierUser()
    {
        return $this->belongsTo(User::class, 'supplier_user_id');
    }
}

