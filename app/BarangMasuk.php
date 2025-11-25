<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuks';
    
    protected $primaryKey = 'BarangMasukID';

    protected $fillable = [
        'SupplierID', 'KodeBarang', 'NamaBarang', 'Harga','TanggalKadaluwarsa', 'jumlahBarang','TanggalMasuk',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'SupplierID', 'supplierID');
    }
}
