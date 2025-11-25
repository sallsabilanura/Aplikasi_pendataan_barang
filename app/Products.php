<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'productID'; 

    protected $fillable = [
        'BarangMasukID', 
        'Stock',
        'KodeBarang'
    ];

    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class, 'BarangMasukID', 'BarangMasukID');
    }

    
}