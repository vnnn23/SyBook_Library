<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class PetugasController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pengguna,email',
            'password' => 'required|string|min:8|confirmed',
            'nomor_telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nomor_telepon' => $request->nomor_telepon,
            'role' => 'petugas',
        ]);

        return redirect()->route('dashboardadmin3')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $petugas = User::where('UserID', $id)->where('role', 'petugas')->firstOrFail();
        $petugas->delete();

        return redirect()->route('dashboardadmin3')->with('success', 'Petugas berhasil dihapus.');
    }
}
