<?php

namespace App\Http\Controllers;

use App\BarangKeluar;
use App\Products;
use App\Cabang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::query();
    
        // Mengecek apakah parameter pencarian ada dan tidak kosong
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('products', function($q) use ($search) {  // Diubah menjadi 'products'
                $q->whereHas('barangMasuk', function($q) use ($search) { // Ditambahkan whereHas bersarang untuk 'barangMasuk'
                    $q->where('NamaBarang', 'LIKE', "%{$search}%"); // Pencarian berdasarkan nama barang
                });
            })->orWhereHas('cabang', function($q) use ($search) {
                $q->where('NamaCabang', 'LIKE', "%{$search}%"); // Pencarian berdasarkan nama cabang
            });
        }
    
        // Mengambil hasil pencarian dan mem-paginasi hasilnya
        $barangKeluars = $query->paginate(10);
        return view('barang_keluars.index', compact('barangKeluars'));
    }
    

    public function create()
    {
        $products = Products::all();
        $cabangs = Cabang::all();
        return view('barang_keluars.create', compact('products', 'cabangs'));
    }

    public function store(Request $request)
{
    $validatedData = $request->validate([
        'productID.*' => 'required|exists:products,productID',
        'CabangID.*' => 'required|exists:cabangs,CabangID',
        'jBarang_Keluar.*' => 'required|integer|min:1',
        'BarangKeluar.*' => 'required|in:terjual,reject',
        'TanggalKeluar.*' => 'required|date_format:Y-m-d'
    ]);

    foreach ($request->productID as $index => $productID) {
        $product = Products::find($productID);
        
        // Cek apakah jumlah yang akan dikeluarkan melebihi stok yang ada
        if ($request->jBarang_Keluar[$index] > $product->Stock) {
            return redirect()->back()->withErrors(['jBarang_Keluar' => 'Jumlah barang keluar tidak boleh melebihi stok yang tersedia untuk produk: ' . $product->BarangMasuk->NamaBarang]);
        }
        
        // Cari entri barang keluar yang sudah ada dengan kombinasi productID, CabangID, dan TanggalKeluar
        $existingBarangKeluar = BarangKeluar::where('productID', $productID)
            ->where('CabangID', $request->CabangID[$index])
            ->where('TanggalKeluar', $request->TanggalKeluar[$index])
            ->first();

        if ($existingBarangKeluar) {
            // Jika sudah ada, tambahkan jumlah barang keluar ke entri yang sudah ada
            $existingBarangKeluar->jBarang_Keluar += $request->jBarang_Keluar[$index];
            $existingBarangKeluar->save();
        } else {
            // Jika belum ada, buat entri baru
            BarangKeluar::create([
                'productID' => $productID,
                'CabangID' => $request->CabangID[$index],
                'jBarang_Keluar' => $request->jBarang_Keluar[$index],
                'BarangKeluar' => $request->BarangKeluar[$index],
                'TanggalKeluar' => $request->TanggalKeluar[$index],
            ]);
        }

        // Kurangi stok produk
        $product->Stock -= $request->jBarang_Keluar[$index];
        $product->save();
    }

    return redirect()->route('barang_keluars.index')->with('success', 'Barang keluar berhasil ditambahkan.');
}
    

    public function edit($id)
{
    $products = Products::all();
    $cabangs = Cabang::all();
    $barangKeluar = BarangKeluar::where('BarangKeluarID', $id)->firstOrFail();
    return view('barang_keluars.edit', compact('barangKeluar', 'products', 'cabangs'));
}

public function update(Request $request, $id)
{
    $this->validate($request, [
        'productID' => 'required|exists:products,productID',
        'CabangID' => 'required|exists:cabangs,CabangID',
        'jBarang_Keluar' => 'required|integer|min:1',
        'BarangKeluar' => 'required|in:terjual,reject',
        'TanggalKeluar' => 'required|date_format:Y-m-d'
    ]);

    $barangKeluar = BarangKeluar::where('BarangKeluarID', $id)->firstOrFail();
    $barangKeluar->update($request->all());
    return redirect()->route('barang_keluars.index')->with('success', 'Barang keluar berhasil diperbarui.');
}

public function destroy($id)
{
    $barangKeluar = BarangKeluar::where('BarangKeluarID', $id)->firstOrFail();
    $barangKeluar->delete();
    return redirect()->route('barang_keluars.index')->with('success', 'Barang keluar berhasil dihapus.');
}

public function destroyAll()
{
    BarangKeluar::truncate(); // Menghapus semua data dari tabel barang_keluars
    return redirect()->route('barang_keluars.index')->with('success', 'Semua data barang keluar berhasil dihapus.');
}

}