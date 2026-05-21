<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class UserReportController extends Controller
{
    /**
     * Dashboard User - Tampilkan semua laporan milik user yang login
     */
    public function index()
    {
        $reports = Report::where('user_id', Auth::id())
                        ->latest()
                        ->paginate(10);

        // Hitung statistik laporan user
        $stats = [
            'total' => Report::where('user_id', Auth::id())->count(),
            'baru' => Report::where('user_id', Auth::id())->where('status', 'baru')->count(),
            'diproses' => Report::where('user_id', Auth::id())->where('status', 'diproses')->count(),
            'selesai' => Report::where('user_id', Auth::id())->where('status', 'selesai')->count(),
        ];

        return view('user.reports.index', compact('reports', 'stats'));
    }

    /**
     * Tampilkan form buat laporan baru
     */
    public function create()
    {
        return view('user.reports.create');
    }

    /**
     * Simpan laporan baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input dengan size lebih besar
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string|min:20',
            'lokasi' => 'required|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120', // 5MB = 5120 KB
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

        // Handle upload foto bukti dengan compression
        $fotoPath = null;
        if ($request->hasFile('bukti_foto')) {
            try {
                $file = $request->file('bukti_foto');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Simpan file langsung tanpa compression (lebih simple)
                $fotoPath = $file->storeAs('bukti_foto', $filename, 'public');

            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Gagal mengupload gambar. Silakan coba lagi.');
            }
        }

        // Simpan laporan
        Report::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'lokasi' => $validated['lokasi'],
            'bukti_foto' => $fotoPath,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('user.reports.index')
            ->with('success', 'Laporan berhasil dibuat dan akan segera ditindaklanjuti!');
    }

    /**
     * Tampilkan detail laporan
     */
    public function show(Report $report)
    {
        // Pastikan user hanya bisa lihat laporannya sendiri
        // if ($report->user_id !== Auth::id()) {
        //     abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        // }

        return view('user.reports.show', compact('report'));
    }

    /**
     * Tampilkan form edit laporan
     */
    public function edit(Report $report)
    {
        // Cek kepemilikan
        // if ($report->user_id !== Auth::id()) {
        //     abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        // }

        // Cek status - hanya laporan 'baru' yang bisa diedit
        if ($report->status !== 'baru') {
            return redirect()
                ->route('user.reports.show', $report)
                ->with('error', 'Laporan yang sudah diproses tidak dapat diubah.');
        }

        return view('user.reports.edit', compact('report'));
    }

    /**
     * Update laporan
     */
    public function update(Request $request, Report $report)
    {
        // Cek kepemilikan
        // if ($report->user_id !== Auth::id()) {
        //     abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        // }

        // Cek status
        if ($report->status !== 'baru') {
            return redirect()
                ->route('user.reports.show', $report)
                ->with('error', 'Laporan yang sudah diproses tidak dapat diubah.');
        }

        // Validasi dengan size lebih besar
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string|min:20',
            'lokasi' => 'required|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120', // 5MB
        ], [
            'judul.required' => 'Judul laporan wajib diisi',
            'isi.required' => 'Isi laporan wajib diisi',
            'isi.min' => 'Isi laporan minimal 20 karakter',
            'lokasi.required' => 'Lokasi kejadian wajib diisi',
            'bukti_foto.image' => 'File harus berupa gambar',
            'bukti_foto.mimes' => 'Format gambar yang diizinkan: JPEG, PNG, JPG, WEBP, GIF',
            'bukti_foto.max' => 'Ukuran gambar maksimal 5MB',
        ]);

        // Handle upload foto baru
        if ($request->hasFile('bukti_foto')) {
            try {
                // Hapus foto lama jika ada
                if ($report->bukti_foto && Storage::disk('public')->exists($report->bukti_foto)) {
                    Storage::disk('public')->delete($report->bukti_foto);
                }

                // Upload foto baru
                $file = $request->file('bukti_foto');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $validated['bukti_foto'] = $file->storeAs('bukti_foto', $filename, 'public');

            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Gagal mengupload gambar. Silakan coba lagi.');
            }
        }

        // Update laporan
        $report->update($validated);

        return redirect()
            ->route('user.reports.show', $report)
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    /**
     * Hapus laporan
     */
    public function destroy(Report $report)
    {
        // Cek kepemilikan
        // if ($report->user_id !== Auth::id()) {
        //     abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        // }

        // Cek status - hanya laporan 'baru' yang bisa dihapus
        if ($report->status !== 'baru') {
            return redirect()
                ->route('user.reports.index')
                ->with('error', 'Laporan yang sudah diproses tidak dapat dihapus.');
        }

        // Hapus foto jika ada
        if ($report->bukti_foto && Storage::disk('public')->exists($report->bukti_foto)) {
            Storage::disk('public')->delete($report->bukti_foto);
        }

        // Hapus laporan
        $report->delete();

        return redirect()
            ->route('user.reports.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}
