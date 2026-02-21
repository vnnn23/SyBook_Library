<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user', 'buku')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create($bukuId)
    {
        $buku = Buku::findOrFail($bukuId);
        return view('peminjaman.create', compact('buku'));
    }

    /**
     * Simpan peminjaman baru
     * Status awal: 
     * - Jika stok tersedia: menunggu konfirmasi
     * - Jika stok habis: menunggu antrian
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,BukuID',
            'tanggal_pinjam' => 'required|date_format:Y-m-d H:i',
            'tanggal_kembali' => 'required|date_format:Y-m-d H:i|after:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        $tanggalPinjam = Carbon::createFromFormat('Y-m-d H:i', $request->tanggal_pinjam);
        $tanggalKembali = Carbon::createFromFormat('Y-m-d H:i', $request->tanggal_kembali);
        $now = Carbon::now();

        // Validasi 1: Tanggal pinjam tidak boleh di masa lalu
        if ($tanggalPinjam < $now) {
            return response()->json([
                'success' => false, 
                'message' => 'Tanggal pinjam tidak boleh di masa lalu. Pilih tanggal dan waktu hari ini atau di kemudian hari.'
            ], 422);
        }

        // Validasi 2: Jam pinjam harus antara 08:00-17:00
        $jamPinjam = $tanggalPinjam->hour;
        if ($jamPinjam < 8 || $jamPinjam >= 17) {
            return response()->json([
                'success' => false, 
                'message' => 'Peminjaman hanya bisa dilakukan antara jam 08:00 - 17:00.'
            ], 422);
        }

        // Validasi 3: Jam kembali harus antara 08:00-17:00
        $jamKembali = $tanggalKembali->hour;
        if ($jamKembali < 8 || $jamKembali >= 17) {
            return response()->json([
                'success' => false, 
                'message' => 'Pengembalian hanya bisa dilakukan antara jam 08:00 - 17:00.'
            ], 422);
        }

        // Validasi 4: Tanggal kembali harus lebih maju dari tanggal pinjam (minimal beberapa menit)
        if ($tanggalKembali <= $tanggalPinjam) {
            return response()->json([
                'success' => false, 
                'message' => 'Tanggal dan waktu pengembalian harus lebih maju dari tanggal dan waktu pinjam.'
            ], 422);
        }

        // Validasi 5: Durasi maksimal 30 hari
        $durasiHari = $tanggalKembali->diffInDays($tanggalPinjam);
        if ($durasiHari > 30) {
            return response()->json([
                'success' => false, 
                'message' => 'Durasi peminjaman maksimal 30 hari. Durasi yang dipilih adalah ' . $durasiHari . ' hari.'
            ], 422);
        }

        // Cek apakah buku sedang dipinjam (status: siap diambil atau sedang dipinjam)
        $sedangDipinjam = Peminjaman::where('BukuID', $buku->BukuID)
            ->whereIn('statuspeminjaman', ['siap diambil', 'sedang dipinjam'])
            ->exists();

        // Jika stok tersedia dan tidak sedang dipinjam
        if (isset($buku->stok) && $buku->stok > 0 && !$sedangDipinjam) {
            // Status: menunggu konfirmasi
            Peminjaman::create([
                'UserID' => Auth::id(),
                'BukuID' => $buku->BukuID,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'statuspeminjaman' => 'menunggu konfirmasi',
                'durasi' => $durasiHari ?: 1,
            ]);

            return response()->json(['success' => true, 'message' => 'Peminjaman berhasil diajukan.'], 200);
        } else {
            // Status: menunggu antrian (stok habis atau sedang dipinjam)
            Peminjaman::create([
                'UserID' => Auth::id(),
                'BukuID' => $buku->BukuID,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'statuspeminjaman' => 'menunggu antrian',
                'durasi' => $durasiHari ?: 1,
            ]);

            return response()->json(['success' => true, 'message' => 'Stok sedang habis. Peminjaman Anda akan dimasukkan ke dalam antrian.'], 200);
        }
    }

    /**
     * Konfirmasi peminjaman oleh admin
     * Status: menunggu konfirmasi -> siap diambil
     */
    public function confirm($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->statuspeminjaman = 'siap diambil';
        $peminjaman->confirmed_by = Auth::id();
        $peminjaman->qr_code = Str::random(10); // Generate simple QR code
        $peminjaman->save();

        return redirect()->back()->with('success', 'Peminjaman dikonfirmasi, QR code telah dibuat.');
    }

    /**
     * Scan QR code untuk pengambilan buku
     * Status: siap diambil -> sedang dipinjam (menunggu pengembalian)
     */
    public function scan(Request $request)
    {
        $request->validate([
            'kode_peminjaman' => 'required|string',
        ]);

        $peminjaman = Peminjaman::where('qr_code', $request->kode_peminjaman)->first();

        if (!$peminjaman) {
            return back()->with('error', 'Kode peminjaman tidak ditemukan.');
        }

        if ($peminjaman->statuspeminjaman === 'siap diambil') {
            $buku = $peminjaman->buku;
            if (!$buku || !isset($buku->stok) || $buku->stok <= 0) {
                return back()->with('error', 'Stok buku tidak mencukupi untuk pengambilan.');
            }
            // Kurangi stok saat buku diambil
            $buku->decrement('stok');

            $peminjaman->statuspeminjaman = 'sedang dipinjam';
            $peminjaman->save();
            return back()->with('success', 'Buku berhasil diambil.');
        }

        return back()->with('error', 'Status tidak valid untuk pengambilan.');
    }

    public function riwayat()
    {
        $peminjaman = Peminjaman::where('UserID', Auth::id())
            ->with('buku')
            ->orderBy('PeminjamanID', 'desc')
            ->distinct()
            ->get();
        return view('peminjaman.riwayat', compact('peminjaman'));
    }

    /**
     * Kembalikan buku yang sedang dipinjam
     * Status: sedang dipinjam -> menunggu konfirmasi pengembalian
     * Menghitung denda berdasarkan tanggal pengembalian aktual
     */
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->UserID !== Auth::id()) {
            abort(403);
        }
        if ($peminjaman->statuspeminjaman === 'sedang dipinjam') {
            $peminjaman->statuspeminjaman = 'menunggu konfirmasi pengembalian';
            $peminjaman->tanggal_kembali_aktual = now();
            
            // Hitung denda jika lewat dari tanggal_kembali yang di-input
            // Denda: 5000 per hari
            if ($peminjaman->tanggal_kembali_aktual->gt($peminjaman->tanggal_kembali)) {
                $hariTerlambat = $peminjaman->tanggal_kembali_aktual->diffInDays($peminjaman->tanggal_kembali);
                // Jika ada sisa jam/menit, hitung sebagai 1 hari penuh
                if ($peminjaman->tanggal_kembali_aktual->diff($peminjaman->tanggal_kembali)->f > 0) {
                    $hariTerlambat++;
                }
                $peminjaman->denda = $hariTerlambat * 5000; // Denda 5000 per hari
            }
            $peminjaman->save();
            return redirect()->back()->with('success', 'Pengembalian diajukan, menunggu konfirmasi.');
        }
        return redirect()->back()->with('error', 'Status tidak valid.');
    }

    /**
     * Konfirmasi pengembalian buku oleh admin
     * Status: menunggu konfirmasi pengembalian -> dikembalikan
     */
    public function confirmReturn($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->statuspeminjaman === 'menunggu konfirmasi pengembalian') {
            $peminjaman->statuspeminjaman = 'dikembalikan';
            // Tambah stok kembali
            $buku = $peminjaman->buku;
            if ($buku) {
                $buku->increment('stok');
            }
            $peminjaman->save();
            return redirect()->back()->with('success', 'Pengembalian dikonfirmasi.');
        }
        return redirect()->back()->with('error', 'Status tidak valid untuk konfirmasi pengembalian.');
    }

    public function adminIndex()
    {
        $peminjaman = Peminjaman::with('user', 'buku')->orderBy('PeminjamanID', 'desc')->get();
        return view('dashboardadmin4', compact('peminjaman'));
    }

    public function getPeminjamanByCode(Request $request)
    {
        $kode = $request->input('kode_peminjaman');
        $peminjaman = Peminjaman::with('user', 'buku')->where('qr_code', $kode)->first();

        if ($peminjaman) {
            return response()->json([
                'nama' => $peminjaman->user->nama,
                'buku' => $peminjaman->buku->judul,
                'durasi' => $peminjaman->durasi . ' Hari / ' . $peminjaman->tanggal_pinjam->format('d M Y H:i') . ' - ' . $peminjaman->tanggal_kembali->format('d M Y H:i'),
            ]);
        }

        return response()->json(['error' => 'Kode tidak ditemukan'], 404);
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->statuspeminjaman = 'ditolak';
        $peminjaman->save();

        return redirect()->back()->with('success', 'Peminjaman ditolak.');
    }

    public function cancel($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->statuspeminjaman === 'siap diambil') {
            $peminjaman->statuspeminjaman = 'dibatalkan';
            $peminjaman->save();
            return redirect()->back()->with('success', 'Peminjaman dibatalkan.');
        }
        return redirect()->back()->with('error', 'Tidak dapat membatalkan.');
    }

    public function exportPdf()
    {
        $peminjaman = Peminjaman::with('user', 'buku')->get();
        $pdf = \PDF::loadView('peminjaman.pdf', compact('peminjaman'));
        return $pdf->download('daftar_peminjaman.pdf');
    }
}