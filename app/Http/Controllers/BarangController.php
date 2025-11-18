<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{

    public function search(Request $request)
    {
        $query = $request->input('query');

        $barang = Barang::where('nama_barang', 'LIKE', "%{$query}%")
            ->orWhere('asal_barang', 'LIKE', "%{$query}%")
            ->orWhere('kategori', 'LIKE', "%{$query}%")
            ->paginate(5);

        return view('toko.barang',compact('barang', 'query'));
    }

    public function pagination(Request $request)
    {
        $itemsPerPage = 5;
        $barang = Barang::paginate($itemsPerPage);

        return view('toko.barang', compact('barang'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::paginate(5);
        return view('toko.barang', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'asal_barang' => 'required',
            'jumlah_barang' => 'required|integer',
            'kategori' => 'required',
        ]);

        Barang::create([
            'nama_barang' => $validated['nama_barang'],
            'asal_barang' => $validated['asal_barang'],
            'jumlah_barang' => $validated['jumlah_barang'],
            'kategori' => $validated['kategori'],
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('toko.barang_edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        Request()->validate([
            'nama_barang' => 'required',
            'asal_barang' => 'required',
            'jumlah_barang' => 'required|integer',
            'kategori' => 'required',
        ]);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'asal_barang' => $request->asal_barang,
            'jumlah_barang' => $request->jumlah_barang,
            'kategori' => $request->kategori,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang deleted successfully!');
    }
}
