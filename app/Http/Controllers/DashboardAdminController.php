<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\KategoriBuku;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategoris');

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('judul', 'like', '%' . $search . '%');
        }

        // Filter kategori
        if ($request->has('kategori') && !empty($request->kategori)) {
            $kategoriId = $request->kategori;
            $query->whereExists(function ($subQuery) use ($kategoriId) {
                $subQuery->selectRaw(1)
                         ->from('kategoribuku_relasi')
                         ->whereRaw('kategoribuku_relasi.BukuID = buku.BukuID')
                         ->where('kategoribuku_relasi.KategoriID', $kategoriId);
            });
        }

        $buku = $query->get();
        $kategoris = KategoriBuku::all();

        return view('dashboardadmin', compact('buku', 'kategoris'));
    }
}