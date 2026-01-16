<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',         // Nama Obat
        'description',  // Keterangan
        'stock',        // Jumlah Stok Tersedia
        'price',        // Harga Satuan
    ];

    public function getPriceRpAttribute()
    {
        return "Rp " . number_format($this->price, 0, ',', '.');
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock > 10) {
            return '<span class="badge bg-success">Stok Aman</span>';
        } elseif ($this->stock > 0) {
            return '<span class="badge bg-warning text-dark">Hampir Habis</span>';
        } else {
            return '<span class="badge bg-danger">Habis</span>';
        }
    }
}