<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pinjaman;
use App\Models\Buku;
use App\Models\User;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $user = Auth::user();

        // Total pinjaman user
        $totalPinjaman = $user->pinjaman()->count();

        // Sedang dipinjam (status = 'dipinjam')
        $sedangDipinjam = $user->pinjaman()->where('status', 'dipinjam')->count();

        // Sudah dikembalikan (status = 'dikembalikan')
        $sudahDikembalikan = $user->pinjaman()->where('status', 'dikembalikan')->count();

        // Peminjaman aktif (sedang dipinjam)
        $peminjamanAktif = $user->pinjaman()
            ->with('buku')
            ->where('status', 'dipinjam')
            ->latest('tanggal_pinjam')
            ->get();

        // Riwayat peminjaman (10 terbaru)
        $riwayatPeminjaman = $user->pinjaman()
            ->with('buku')
            ->latest('created_at')
            ->take(10)
            ->get();

        return view('user-dashboard', compact(
            'totalPinjaman',
            'sedangDipinjam',
            'sudahDikembalikan',
            'peminjamanAktif',
            'riwayatPeminjaman'
        ));
    }

    public function adminDashboard()
    {
        // Total buku: jumlah salinan (sum stok)
        $totalBuku = Buku::sum('stok');

        // Sedang dipinjam
        $sedangDipinjam = Pinjaman::where('status', 'dipinjam')->count();

        // Sudah dikembalikan
        $sudahDikembalikan = Pinjaman::where('status', 'dikembalikan')->count();

        // Total peminjam (anggota)
        $totalPeminjam = User::count();

        // Pinjaman terbaru (5 terakhir)
        $pinjamanTerbaru = Pinjaman::with(['user', 'buku'])->latest('created_at')->take(5)->get();

        return view('home', compact('totalBuku', 'sedangDipinjam', 'sudahDikembalikan', 'totalPeminjam', 'pinjamanTerbaru'));
    }
}
