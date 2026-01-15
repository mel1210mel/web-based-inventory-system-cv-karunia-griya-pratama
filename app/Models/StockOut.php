<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'receiver_name',
        'customer_id',          // ✅ sudah sesuai migrasi & controller
        'quantity',
        'tanggal_keluar',
        'status',
    ];

    protected $dates = ['tanggal_keluar'];

    // Relasi ke barang
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Relasi ke user yang login sebagai customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Helper status
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }
}
