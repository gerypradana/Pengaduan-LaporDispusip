<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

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
            
            // Buat laporan hanya untuk user biasa
            if ($user->isUser()) {
                Report::create([
                    'user_id' => $user->id,
                    'judul' => $reportData['judul'],
                    'isi' => $reportData['isi'],
                    'lokasi' => $reportData['lokasi'],
                    'bukti_foto' => $reportData['bukti_foto'] ?? null,
                    'status' => 'baru',
                ]);
                
                session()->forget('pending_report');
                
                return redirect()->route('user.dashboard')
                    ->with('success', 'Login berhasil! Laporan Anda telah terkirim dan akan segera ditindaklanjuti.');
            }
            
            // Jika admin/superadmin login, hapus pending report
            session()->forget('pending_report');
        }

        // Redirect berdasarkan role
        if ($user->isAdmin()) {
            return redirect()->intended(route('superadmin.dashboard'));
        } elseif ($user->isPetugas()) {
            return redirect()->intended(route('admin.dashboard'));
        } else {
            return redirect()->intended(route('user.dashboard'));
        }
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout');
    }
}