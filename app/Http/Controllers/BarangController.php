<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    
    public function index()
    {
        $data = Barang::all();
        return view('home', compact('data')); 
    }

    
    public function listBarang()
    {
        $data = Barang::all();
        return view('barang.index', compact('data')); 
    }

    
    public function create()
{
    
    $kategori = \App\Models\Kategori::all(); 
    
    
    return view('barang.create', compact('kategori'));
}
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'kategori_id' => 'required',
        ]);

        Barang::create($request->all());

        // Redirect kembali ke halaman utama (/)
        return redirect('/')->with('success', 'Data Berhasil Disimpan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoris = Kategori::all(); 

        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'kategori_id' => 'required',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

       
        return redirect('/')->with('success', 'Barang berhasil diupdate!');
    }

    
    public function show($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.show', compact('barang')); 
    }

    
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        
        return redirect('/')->with('success', 'Barang berhasil dihapus!');
    }
}