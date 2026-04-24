<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // --- 1. FITUR HONEYPOT (PERANGKAP BOT) ---
        // Jika input tersembunyi 'hp_field' ada isinya, tandanya ini BOT.
        // Kita langsung abort 403 agar tidak membebani server.
        if ($request->filled('hp_field')) {
            return abort(403, 'Akses Ditolak! Aktivitas bot terdeteksi.');
        }

        // --- 2. VALIDASI DATA ---
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // --- 3. LOGIKA PENENTUAN ROLE ---
        // Silakan ganti 'RAHASIATATIB' dengan kode rahasia admin kamu
        $role = ($request->admin_code === 'RAHASIATATIB') ? 'admin' : 'user';

        // --- 4. PEMBUATAN USER ---
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role, 
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}