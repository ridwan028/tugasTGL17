<?php

namespace App\Http\Controllers;

use App\Models\distribusi;
use Illuminate\Http\Request;

class DistribusiController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('search');
        $barang = \App\Models\Barang::all();
        $distribusi = distribusi::where('tujuan_distribusi', 'LIKE', "%{$query}%")
            ->orWhere('tanggal_distribusi', 'LIKE', "%{$query}%")
            ->orWhere('status', 'LIKE', "%{$query}%")
            ->paginate(5);

        return view('toko.distribusi',compact('barang', 'distribusi', 'query'));
    }

    public function pagination(Request $request)
    {
        $itemsPerPage = 5;
        $distribusi = distribusi::paginate($itemsPerPage);

        return view('toko.distribusi', compact('distribusi'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = \App\Models\Barang::all();
        $distribusi = distribusi::paginate(5);
        return view('toko.distribusi', compact('distribusi', 'barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = \App\Models\Barang::all();
        return view('toko.distribusi', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Request()->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah_distribusi' => 'required|integer',
            'tujuan_distribusi' => 'required',
            'status' => 'required',
            'tanggal_distribusi' => 'required|date',

        ]);

        distribusi::create([
            'barang_id' => $request->barang_id,
            'jumlah_distribusi' => $request->jumlah_distribusi,
            'tujuan_distribusi' => $request->tujuan_distribusi  ,
            'status' => $request->status,
            'tanggal_distribusi' => $request->tanggal_distribusi,
        ]);

        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(distribusi $distribusi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(distribusi $distribusi)
    {
        return view('toko.distribusi_edit', compact('distribusi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, distribusi $distribusi)
    {
        Request()->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah_distribusi' => 'required|integer',
            'tujuan_distribusi' => 'required',
            'status' => 'required',
            'tanggal_distribusi' => 'required|date',
        ]);

        $distribusi->update([
            'barang_id' => $request->barang_id,
            'jumlah_distribusi' => $request->jumlah_distribusi,
            'tujuan_distribusi' => $request->tujuan_distribusi  ,
            'status' => $request->status,
            'tanggal_distribusi' => $request->tanggal_distribusi,
        ]);

        return redirect()->route('distribusi.index')
            ->with('success', 'Data distribusi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(distribusi $distribusi)
    {
        $distribusi->delete();

        return redirect()->route('distribusi.index')->with('success', 'Data distribusi berhasil dihapus.');
    }
}
