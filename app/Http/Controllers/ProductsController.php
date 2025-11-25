<?php

namespace App\Http\Controllers;

use App\Products;
use App\BarangMasuk;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        // Get today's date
        $today = now();
        // Get the date one month from today
        $oneMonthFromNow = now()->addMonth();
    
        // Retrieve products, including the barangMasuk relationship
        $products = Products::with('barangMasuk')
            ->where(function ($query) use ($search) {
                $query->where('Stock', 'LIKE', "%{$search}%")
                      ->orWhereHas('barangMasuk', function ($q) use ($search) {
                          $q->where('NamaBarang', 'LIKE', "%{$search}%");
                      });
            })
            ->get();
    
        // Loop through products to check expiration dates
        foreach ($products as $product) {
            if ($product->barangMasuk) {
                $expirationDate = $product->barangMasuk->TanggalKadaluwarsa;
                if ($today->diffInDays($expirationDate) <= 30 && $today->diffInDays($expirationDate) >= 0) {
                    $product->expiring_soon = true; // Mark product as expiring soon
                }
            }
        }
    
        return view('products.index', ['products' => $products]);
    }
    

    // Menampilkan form untuk menambah produk baru
    public function create()
    {
        $barangMasuks = BarangMasuk::all();
        return view('products.create', compact('barangMasuks'));
    }

    // Menyimpan produk baru atau menambah stok produk yang sudah ada
    // Menyimpan produk baru atau menambah stok produk yang sudah ada
public function store(Request $request)
{
    $request->validate([
        'BarangMasukID' => 'required',
        'Stock' => 'required|numeric|min:1',
    ]);

    // Ambil data barang masuk berdasarkan ID
    $barangMasuk = BarangMasuk::find($request->BarangMasukID);

    // Cek apakah stok yang dimasukkan lebih dari stok barang masuk
    if ($request->Stock > $barangMasuk->jumlahBarang) {
        return redirect()->back()->withErrors(['Stock' => 'Stok tidak boleh melebihi jumlah barang masuk.']);
    }

    // Cek apakah produk dengan nama yang sama sudah ada
    $existingProduct = Products::where('BarangMasukID', $request->BarangMasukID)->first();

    if ($existingProduct) {
        // Jika produk sudah ada, tambah stoknya
        $existingProduct->Stock += $request->Stock;
        $existingProduct->save();
    } else {
        // Jika produk belum ada, buat produk baru
        Products::create([
            'BarangMasukID' => $request->BarangMasukID,
            'Stock' => $request->Stock,
        ]);
    }

    // Kurangi jumlah barang di tabel BarangMasuk
    $barangMasuk->jumlahBarang -= $request->Stock;
    $barangMasuk->save();

    return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
}

    // Menampilkan form untuk mengedit produk
    public function edit($id)
    {
        $product = Products::findOrFail($id);
        $barangMasuks = BarangMasuk::all();
        return view('products.edit', compact('product', 'barangMasuks'));
    }

    // Memperbarui data produk
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'BarangMasukID' => 'required|exists:barang_masuks,BarangMasukID',
            'Stock' => 'required|integer',
        ]);

        $product = Products::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    // Menampilkan produk berdasarkan cabang
    public function index_cabang(Request $request)
    {
        $CabangID = $request->input('CabangID');
        $products = Products::all();

        return view('products.index_cabang', ['products' => $products]);
    }

    // Memperbarui stok produk (jika barang masuk)
    public function updateStock(Request $request)
    {
        $product = Products::findOrFail($request->productID);
        $product->Stock += $request->jumlahBarang;
        $product->save();

        return response()->json(['success' => true, 'newStock' => $product->Stock]);
    }
}
