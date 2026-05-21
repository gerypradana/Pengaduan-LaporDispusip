<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan form registrasi
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user baru
     * Setelah register, otomatis submit laporan jika ada di session
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'nik' => ['required', 'string', 'size:16', 'unique:'.User::class, 'regex:/^[0-9]+$/'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.size' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'nik.regex' => 'NIK harus berupa angka',
            'name.required' => 'Nama lengkap wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Buat user baru dengan role 'user'
        $user = User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Cek apakah ada laporan pending di session
        if (session()->has('pending_report')) {
            $reportData = session('pending_report');
            
            // Pindahkan foto dari temp ke folder permanent
            if (isset($reportData['bukti_foto'])) {
                $tempPath = $reportData['bukti_foto'];
                if (Storage::disk('public')->exists($tempPath)) {
                    $filename = basename($tempPath);
                    $newFilename = str_replace('temp_', '', $filename);
                    $newPath = 'bukti_foto/' . $newFilename;
                    
                    Storage::disk('public')->move($tempPath, $newPath);
                    $reportData['bukti_foto'] = $newPath;
                }
            }
            
            // Buat laporan
            Report::create([
                'user_id' => $user->id,
                'judul' => $reportData['judul'],
                'isi' => $reportData['isi'],
                'lokasi' => $reportData['lokasi'],
                'bukti_foto' => $reportData['bukti_foto'] ?? null,
                'status' => 'baru',
            ]);
            
            // Hapus session
            session()->forget('pending_report');
            
            return redirect()->route('user.dashboard')
                ->with('success', 'Pendaftaran berhasil! Laporan Anda telah terkirim dan akan segera ditindaklanjuti.');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di LaporMas.');
    }
}