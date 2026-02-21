<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class AuthController extends Controller
{
    /**
     * Redirect user to Google for authentication
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google callback
     */
    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
        } catch (Exception $e) {
            // Log the error for debugging
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Gagal melakukan autentikasi Google: ' . $e->getMessage());
        }

        // Check if user exists, if not create new user
        $authUser = User::where('email', $user->email)->first();

        if ($authUser) {
            Auth::login($authUser, true);
        } else {
            // Create new user with default role 'user'
            $newUser = User::create([
                'nama' => $user->name,
                'email' => $user->email,
                'password' => bcrypt(uniqid()), // Generate random password
                'role' => 'user', // Default role
                'foto_profil' => $user->avatar,
            ]);

            Auth::login($newUser, true);
        }

        $loggedInUser = Auth::user();
        if ($loggedInUser->role === 'admin') {
            return redirect('/dashboardadmin');
        } elseif ($loggedInUser->role === 'petugas') {
            return redirect('/dashboardpetugas');
        } else {
            return redirect()->route('books');
        }
    }

    /**
     * Handle email/password login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            $request->session()->forget('url.intended');
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect('/dashboardadmin');
            } elseif ($user->role === 'petugas') {
                return redirect('/dashboardpetugas');
            } else {
                return redirect()->route('books');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    /**
     * Handle email/password register
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pengguna',
            'password' => 'required|string|min:8|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['nama', 'email', 'password']);
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'user';

        if ($request->hasFile('foto_profil')) {
            try {
                $file = $request->file('foto_profil');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Store file using Laravel Storage to public disk
                $path = Storage::disk('public')->putFileAs('profiles', $file, $filename);
                $data['foto_profil'] = $path;
            } catch (Exception $e) {
                \Log::error('Profile photo upload error: ' . $e->getMessage());
                // Continue registration without photo if upload fails
            }
        }

        $user = User::create($data);

        Auth::login($user);

        return redirect()->route('books');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('books');
    }
}
