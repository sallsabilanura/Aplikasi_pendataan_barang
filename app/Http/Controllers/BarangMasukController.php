<?php

namespace App\Http\Controllers;

use App\BarangMasuk;
use App\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource with search functionality.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    $search = $request->input('search');
    $barangMasuks = BarangMasuk::with('supplier')
        ->where('NamaBarang', 'like', '%' . $search . '%')
        ->orderBy('created_at', 'desc') // Urutkan berdasarkan yang terbaru
        ->paginate(10); // Sesuaikan jumlah pagination sesuai kebutuhan

    // Cek apakah barang ditemukan
    $message = '';
    if ($barangMasuks->isEmpty()) {
        $message = 'Barang tidak ditemukan.';
    }

    return view('barang_masuks.index', compact('barangMasuks', 'search', 'message'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
{
    $suppliers = Supplier::all(); // Mengambil semua supplier dari database

    return view('barang_masuks.create', compact('suppliers'));
}


    /** 
     * Store a newly created resource in storage.
             *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */ 
    public function store(Request $request)
{
    // Validasi input
    $this->validate($request, [
        'SupplierID' => 'required|exists:suppliers,supplierID',
        'NamaBarang.*' => 'required|string|max:50',
        'Harga.*' => 'required|numeric',
        'jumlahBarang.*' => 'required|integer',
        'TanggalMasuk.*' => 'required|date',
        'TanggalKadaluwarsa.*' => 'required|date|after:TanggalMasuk.*', // Pastikan tanggal kadaluwarsa setelah tanggal masuk
    ]);

    $supplierID = $request->input('SupplierID');
    $namaBarangList = $request->input('NamaBarang');
    $hargaList = $request->input('Harga');
    $jumlahBarangList = $request->input('jumlahBarang');
    $tanggalMasukList = $request->input('TanggalMasuk');
    $tanggalKadaluwarsaList = $request->input('TanggalKadaluwarsa');

    foreach ($namaBarangList as $key => $namaBarang) {
        $tanggalMasuk = $tanggalMasukList[$key];
        $tanggalKadaluwarsa = $tanggalKadaluwarsaList[$key];

        // Cek apakah barang dengan nama, supplier, dan tanggal yang sama sudah ada
        $existingBarang = BarangMasuk::where('SupplierID', $supplierID)
                                     ->where('NamaBarang', $namaBarang)
                                     ->where('TanggalMasuk', $tanggalMasuk)
                                     ->where('TanggalKadaluwarsa', $tanggalKadaluwarsa)
                                     ->first();

        if ($existingBarang) {
            // Jika barang sudah ada dengan tanggal yang sama, update jumlah barang
            $existingBarang->jumlahBarang += $jumlahBarangList[$key];
            $existingBarang->save();
        } else {
            // Jika barang belum ada dengan kombinasi tanggal yang sama, tambahkan sebagai barang baru
            $lastEntry = BarangMasuk::orderBy('KodeBarang', 'desc')->first();
            $nextNumber = $lastEntry ? intval($lastEntry->KodeBarang) + 1 : 1;
            $kodeBarang = str_pad($nextNumber, 5, '0', STR_PAD_LEFT); // Memastikan kode barang selalu 5 digit

            BarangMasuk::create([
                'SupplierID' => $supplierID,
                'KodeBarang' => $kodeBarang,
                'NamaBarang' => $namaBarang,
                'Harga' => $hargaList[$key],
                'jumlahBarang' => $jumlahBarangList[$key],
                'TanggalMasuk' => $tanggalMasuk,
                'TanggalKadaluwarsa' => $tanggalKadaluwarsa,
            ]);
        }
    }

    return redirect()->route('barang_masuks.index')->with('success', 'Barang masuk berhasil ditambahkan.');
}



    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $suppliers = Supplier::all();
        return view('barang_masuks.edit', compact('barangMasuk', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
{
    $this->validate($request, [
        'SupplierID' => 'required|exists:suppliers,supplierID',
        'NamaBarang' => 'required|string|max:50',
        'Harga' => 'required|numeric',
        'jumlahBarang' => 'required|integer',
        'TanggalMasuk' => 'required|date',
        'TanggalKadaluwarsa' => 'required|date|after:TanggalMasuk', // Ensure expiration date is after the entry date
    ]);

    $barangMasuk = BarangMasuk::findOrFail($id);
    $barangMasuk->update([
        'SupplierID' => $request->input('SupplierID'),
        'NamaBarang' => $request->input('NamaBarang'),
        'Harga' => $request->input('Harga'),
        'jumlahBarang' => $request->input('jumlahBarang'),
        'TanggalMasuk' => $request->input('TanggalMasuk'),
        'TanggalKadaluwarsa' => $request->input('TanggalKadaluwarsa'),
    ]);

    return redirect()->route('barang_masuks.index')->with('success', 'Barang masuk berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barangMasuk->delete();
        return redirect()->route('barang_masuks.index')->with('success', 'Barang masuk berhasil dihapus.');
    }
}
