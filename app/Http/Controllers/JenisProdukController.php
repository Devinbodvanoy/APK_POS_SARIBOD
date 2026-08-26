<?php

namespace App\Http\Controllers;

use App\Models\JenisProduk;
use Illuminate\Http\Request;

class JenisProdukController extends Controller
{
    public function index()
    {
        $jenisProduks = JenisProduk::latest()->paginate(10);
        return view('jenis_produk.index', compact('jenisProduks'));
    }

    public function create()
    {
        return view('jenis_produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_produk,nama',
            'deskripsi' => 'nullable|string'
        ]);

        JenisProduk::create($validated);

        return redirect()->route('jenis_produk.index')->with('success', 'Jenis produk berhasil ditambahkan.');
    }

    public function edit(JenisProduk $jenisProduk)
    {
        return view('jenis_produk.edit', compact('jenisProduk'));
    }

    public function update(Request $request, JenisProduk $jenisProduk)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_produk,nama,' . $jenisProduk->id,
            'deskripsi' => 'nullable|string'
        ]);

        $jenisProduk->update($validated);

        return redirect()->route('jenis_produk.index')->with('success', 'Jenis produk berhasil diperbarui.');
    }

    public function destroy(JenisProduk $jenisProduk)
    {
        $jenisProduk->delete();
        return redirect()->route('jenis_produk.index')->with('success', 'Jenis produk berhasil dihapus.');
    }
}
