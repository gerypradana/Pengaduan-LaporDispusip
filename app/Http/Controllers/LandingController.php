<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Tampilkan landing page
     */
    public function index()
    {
        return view('landing.index');
    }

    /**
     * Tampilkan form pengaduan (bisa diakses tanpa login)
     */
    public function formPengaduan()
    {
        return view('landing.form-pengaduan');
    }

    /**
     * Simpan data form sementara ke session
     */
    public function storeTempPengaduan(Request $request)
    {
        // Validasi input dengan size lebih besar
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string|min:20',
            'lokasi' => 'required|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120', // 5MB
        ], [
            'judul.required' => 'Judul laporan wajib diisi',
            'judul.max' => 'Judul maksimal 200 karakter',
            'isi.required' => 'Isi laporan wajib diisi',
            'isi.min' => 'Isi laporan minimal 20 karakter',
            'lokasi.required' => 'Lokasi kejadian wajib diisi',
            'bukti_foto.image' => 'File harus berupa gambar',
            'bukti_foto.mimes' => 'Format gambar yang diizinkan: JPEG, PNG, JPG, WEBP, GIF',
            'bukti_foto.max' => 'Ukuran gambar maksimal 5MB',
        ]);

        // Simpan foto sementara jika ada
        if ($request->hasFile('bukti_foto')) {
            try {
                $file = $request->file('bukti_foto');
                $filename = 'temp_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('temp_photos', $filename, 'public');
                $validated['bukti_foto'] = $path;
            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Gagal mengupload gambar. Silakan coba lagi.');
            }
        }

        // Simpan ke session
        session(['pending_report' => $validated]);

        // Redirect ke register dengan pesan
        return redirect()->route('register')->with('info', 'Silakan daftar/login terlebih dahulu untuk mengirim laporan Anda.');
    }
}