<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pinjaman::with(['user', 'buku']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $pinjaman = $query->latest('created_at')->paginate(12);
        return view('pinjaman.index', compact('pinjaman'));
    }

    public function create(Request $request)
    {
        $buku_id = $request->query('buku_id');
        $buku = null;
        
        if ($buku_id) {
            $buku = Buku::findOrFail($buku_id);
        }
        
        $users = User::all();
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('pinjaman.create', compact('users', 'bukus', 'buku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        // create pinjaman
        $pinjaman = Pinjaman::create($validated);

        // decrement buku stok jika tersedia
        $buku = Buku::find($validated['buku_id']);
        if ($buku && $buku->stok > 0) {
            $buku->decrement('stok');
        }

        return redirect()->route('home')->with('success', 'Buku berhasil dipinjam! Terima kasih telah meminjam.');
    }

    public function show($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        return view('pinjaman.show', compact('pinjaman'));
    }

    public function edit($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $users = User::all();
        $bukus = Buku::all();
        return view('pinjaman.edit', compact('pinjaman', 'users', 'bukus'));
    }

    public function update(Request $request, $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        // handle stok changes when status or buku_id changes
        $oldStatus = $pinjaman->status;
        $oldBukuId = $pinjaman->buku_id;
        $newStatus = $validated['status'];
        $newBukuId = $validated['buku_id'];

        // if previously dipinjam and now dikembalikan -> increment old buku stok
        if ($oldStatus == 'dipinjam' && $newStatus == 'dikembalikan') {
            $oldBuku = Buku::find($oldBukuId);
            if ($oldBuku) {
                $oldBuku->increment('stok');
            }
        }

        // if previously dikembalikan and now dipinjam -> decrement new buku stok
        if ($oldStatus == 'dikembalikan' && $newStatus == 'dipinjam') {
            $newBuku = Buku::find($newBukuId);
            if ($newBuku && $newBuku->stok > 0) {
                $newBuku->decrement('stok');
            }
        }

        // if buku changed while still dipinjam -> adjust stok for old and new buku
        if ($oldBukuId != $newBukuId && $newStatus == 'dipinjam') {
            // return book to old
            $oldBuku = Buku::find($oldBukuId);
            if ($oldBuku) {
                $oldBuku->increment('stok');
            }
            // take from new
            $newBuku = Buku::find($newBukuId);
            if ($newBuku && $newBuku->stok > 0) {
                $newBuku->decrement('stok');
            }
        }

        $pinjaman->update($validated);

        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pinjaman::findOrFail($id)->delete();
        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil dihapus');
    }

    public function kembalikan($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status == 'dikembalikan') {
            return redirect()->route('pengembalian.index')->with('success', 'Pinjaman sudah dikembalikan');
        }

        // ubah status dan tambahkan stok buku
        $pinjaman->status = 'dikembalikan';
        $pinjaman->save();

        $buku = Buku::find($pinjaman->buku_id);
        if ($buku) {
            $buku->increment('stok');
        }

        return redirect()->route('pengembalian.index')->with('success', 'Buku berhasil dikembalikan');
    }

    public function pengembalian()
    {
        $dikembalikan = Pinjaman::with(['user', 'buku'])->where('status', 'dikembalikan')->get();
        return view('pengembalian.index', compact('dikembalikan'));
    }
}
