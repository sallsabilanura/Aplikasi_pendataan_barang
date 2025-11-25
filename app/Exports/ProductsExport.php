<?php

namespace App\Exports;

use App\Products; // Pastikan menggunakan model yang benar

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    /**
     * Mengembalikan koleksi data yang akan diekspor.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Assuming you have a relationship set up in the Products model
        return Products::with('barangMasuk:BarangMasukID,NamaBarang')
                       ->get(['productID', 'BarangMasukID', 'Stock'])
                       ->map(function($product) {
                           return [
                               'productID' => $product->productID,
                               'NamaBarang' => $product->barangMasuk->NamaBarang ?? 'No Name',
                               'Stock' => $product->Stock,
                           ];
                       });
    }
    
    
    
    

    /**
     * Mengembalikan heading untuk data yang diekspor.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',           
            'NamaBarang',  
            'Stock'           
        ];
    }
}
