<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategoris')->orderBy('created_at', 'desc')->get();
        $kategoris = \App\Models\KategoriBuku::all();
        $authors = $buku->pluck('penulis')->unique()->sort();
        $years = $buku->pluck('tahun_terbit')->unique()->sort()->reverse();
        return view('books', [
            'buku' => $buku,
            'kategoris' => $kategoris,
            'authors' => $authors,
            'years' => $years
        ]);
    }

    public function create()
    {
        // only admin or petugas should reach here via middleware
        $kategoris = \App\Models\KategoriBuku::all();
        return view('books.create', compact('kategoris'));
    }

    public function show($id)
    {
        $buku = Buku::with(['kategoris', 'ulasan.user'])->findOrFail($id);
        
        // Hitung peminjaman yang sedang berlangsung
        $peminjamanCount = \App\Models\Peminjaman::where('BukuID', $id)
            ->where('statuspeminjaman', 'sedang dipinjam')
            ->count();
        
        // Hitung total kali buku telah dikembalikan (menghitung per peminjaman)
        $pembacaCount = \App\Models\Peminjaman::where('BukuID', $id)
            ->where('statuspeminjaman', 'dikembalikan')
            ->count();
        
        // Total buku = stok tersedia + yang sedang dipinjam
        $totalBuku = $buku->stok + $peminjamanCount;
        
        // Ambil ulasan dari relasi yang sudah eager-loaded dan urutkan
        $ulasans = $buku->ulasan->sortByDesc('created_at')->values();
        
        // Cek apakah user sudah membaca buku ini
        $sudahMembaca = false;
        $sudahMemberiBulasan = false;
        $inKoleksi = false;
        $hasBorrowedAndReturned = false;
        if (Auth::check()) {
            $hasBorrowedAndReturned = \App\Models\Peminjaman::where('UserID', Auth::id())
                ->where('BukuID', $id)
                ->where('statuspeminjaman', 'dikembalikan')
                ->exists();
            
            $sudahMembaca = $hasBorrowedAndReturned;
            
            $sudahMemberiBulasan = Ulasan::where('UserID', Auth::id())
                ->where('BukuID', $id)
                ->exists();

            // Cek apakah buku sudah di koleksi pribadi
            $inKoleksi = \App\Models\KoleksiPribadi::where('UserID', Auth::id())
                ->where('BukuID', $id)
                ->exists();
        }
        
        return view('detailbooks', [
            'buku' => $buku,
            'totalBuku' => $totalBuku,
            'bukuTersedia' => $buku->stok,
            'peminjamanCount' => $peminjamanCount,
            'pembacaCount' => $pembacaCount,
            'ulasans' => $ulasans,
            'sudahMembaca' => $sudahMembaca,
            'sudahMemberiBulasan' => $sudahMemberiBulasan,
            'hasBorrowedAndReturned' => $hasBorrowedAndReturned,
            'inKoleksi' => $inKoleksi
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1000|max:'.(date('Y')+1),
            'isbn' => 'required|string|unique:buku,isbn',
            'deskripsi' => 'nullable|string',
            'kategoris' => 'required|exists:kategoribuku,KategoriID',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['judul','penulis','penerbit','tahun_terbit','isbn','deskripsi','stok']);

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/covers'), $filename);
            $data['cover'] = 'covers/' . $filename;
        }

        $buku = Buku::create($data);

        if ($request->has('kategoris') && $request->kategoris) {
            $buku->kategoris()->attach($request->kategoris);
        }

        // Redirect based on role: admin -> dashboardadmin, petugas -> dashboardpetugas
        $route = 'dashboardpetugas';
        if (Auth::check() && Auth::user()->role === 'admin') {
            $route = 'dashboardadmin';
        }

        return redirect()->route($route)->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategoris = \App\Models\KategoriBuku::all();
        return view('books.edit', compact('buku', 'kategoris'));
    }

    public function edit2($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategoris = \App\Models\KategoriBuku::all();
        return view('books.edit2', compact('buku', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $this->validate($request, [
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1000|max:'.(date('Y')+1),
            'isbn' => 'required|string|unique:buku,isbn,' . $buku->BukuID . ',BukuID',
            'deskripsi' => 'nullable|string',
            'kategoris' => 'required|exists:kategoribuku,KategoriID',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['judul','penulis','penerbit','tahun_terbit','isbn','deskripsi','stok']);

        if ($request->hasFile('cover')) {
            // delete old cover if exists
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/covers'), $filename);
            $data['cover'] = 'covers/' . $filename;
        }

        $buku->update($data);

        if ($request->has('kategoris') && $request->kategoris) {
            $buku->kategoris()->sync([$request->kategoris]);
        }

        // Redirect based on role: admin -> dashboardadmin, petugas -> dashboardpetugas
        $route = 'dashboardpetugas';
        if (Auth::check() && Auth::user()->role === 'admin') {
            $route = 'dashboardadmin';
        }

        return redirect()->route($route)->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // only admin/petugas middleware protects route; delete cover file if exists
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        // detach categories
        if (method_exists($buku, 'kategoris')) {
            $buku->kategoris()->detach();
        }

        $buku->delete();

        // Redirect based on role: admin -> dashboardadmin, petugas -> dashboardpetugas
        $route = 'dashboardpetugas';
        if (Auth::check() && Auth::user()->role === 'admin') {
            $route = 'dashboardadmin';
        }

        return redirect()->route($route)->with('success', 'Buku berhasil dihapus');
    }
}
