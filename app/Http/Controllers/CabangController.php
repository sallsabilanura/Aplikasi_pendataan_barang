<?php

namespace App\Http\Controllers;

use App\Cabang;
use Illuminate\Http\Request;

class CabangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    // Menangkap input pencarian dari form
    $query = $request->input('search'); 

    if ($query) {
        // Mencari Cabang berdasarkan 'NamaCabang' atau 'AlamatCabang'
        $cabangs = Cabang::where('NamaCabang', 'LIKE', "%{$query}%")->orWhere('AlamatCabang', 'LIKE', "%{$query}%")
                          ->orderBy('created_at', 'desc') // Mengurutkan berdasarkan tanggal pembuatan, terbaru di atas
                          ->get();
    } else {
        // Jika tidak ada query pencarian, ambil semua cabang dan urutkan berdasarkan tanggal pembuatan
        $cabangs = Cabang::orderBy('created_at', 'desc')->get();
    }

    // Menampilkan view 'cabangs.index' dengan data 'cabangs'
    return view('cabangs.index', compact('cabangs'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       $cabangs = Cabang::all();
        return view('cabangs.create', compact('cabangs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'NamaCabang' => 'required|string|max:50',
            'AlamatCabang' => 'required|string',
        ]);

        
        Cabang::create($request->all());
        return redirect()->route('cabangs.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    
    public function edit($id)
    {
        $cabangs = Cabang::findOrFail($id);
        return view('cabangs.edit', compact('cabangs'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Cabang  $cabang
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       
        $this->validate($request,[
            'NamaCabang' => 'required|string|max:50',
            'AlamatCabang' => 'required|string',
        ]);

        $cabangs = Cabang::findOrFail($id);
        $cabangs->update($request->all());
        return redirect()->route('cabangs.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Cabang  $cabang
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cabangs = cabang::findOrFail($id);
        $cabangs->delete();
        return redirect()->route('cabangs.index')->with('success', 'Cabang berhasil dihapus.');
    }
}
