<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Products;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluars';
    
    // Define the primary key field name
    protected $primaryKey = 'BarangKeluarID';

    protected $fillable = [
        'productID', 'CabangID', 'jBarang_Keluar', 'BarangKeluar', 'TanggalKeluar',
    ];

    public function products()
    {
        return $this->belongsTo(Products::class, 'productID', 'productID');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'CabangID', 'CabangID');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($barangKeluar) {
            $product = Products::find($barangKeluar->productID);
            if ($product) {
                $product->Stock -= $barangKeluar->jBarang_Keluar;
                $product->save();
            }
        });
    }
}

