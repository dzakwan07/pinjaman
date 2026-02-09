<?php

// app/Http/Controllers/BukuController.php
namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        // Pencarian berdasarkan judul atau penulis
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%');
        }

        // Filter berdasarkan status ketersediaan
        if ($request->filled('status')) {
            if ($request->input('status') === 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->input('status') === 'habis') {
                $query->where('stok', '=', 0);
            }
        }

        $buku = $query->latest('created_at')->paginate(8);
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $path = $file->store('buku', 'public');
            $data['gambar'] = $path;
        }

        Buku::create($data);
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
                Storage::disk('public')->delete($buku->gambar);
            }
            
            $file = $request->file('gambar');
            $path = $file->store('buku', 'public');
            $data['gambar'] = $path;
        }

        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diupdate');
    }

    public function destroy($id)
    {
        Buku::destroy($id);
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus');
    }
}

