<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
   
    protected $table = 'cabangs';
    protected $primaryKey = 'CabangID';
    protected $fillable = [
        'NamaCabang', 'AlamatCabang'
    ];

    
    
}
