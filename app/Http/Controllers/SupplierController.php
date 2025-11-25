<?php

namespace App\Http\Controllers;

use App\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');

        if ($query) {
            $suppliers = Supplier::where('NamaSupplier', 'LIKE', "%{$query}%")
                                 ->orWhere('Email', 'LIKE', "%{$query}%")
                                 ->orWhere('Alamat', 'LIKE', "%{$query}%")
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        } else {
            $suppliers = Supplier::orderBy('created_at', 'desc')->get();
        }

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'NamaSupplier' => 'required|string|max:50',
            'Email' => 'required|string|email|max:50|unique:suppliers,Email',
            'NoTelp' => 'required|string|max:20',
            'Alamat' => 'required|string',
        ]);

        Supplier::create($request->all());

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);


        $this->validate($request, [
            'NamaSupplier' => 'required|string|max:50',
            'Email' => 'required|string|email|max:50|unique:suppliers,Email,' . $supplier->supplierID . ',supplierID',
            'NoTelp' => 'required|string|max:20',
            'Alamat' => 'required|string',
        ]);

        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
