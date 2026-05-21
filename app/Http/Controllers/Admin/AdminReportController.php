<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminReportController extends Controller
{
    /**
     * Dashboard Petugas - Ringkasan & 10 laporan terbaru
     */
    public function dashboard()
    {
        // Ambil 10 laporan terbaru saja
        $reports = Report::with(['user', 'admin'])->latest()->take(10)->get();

        // Statistik semua laporan
        $stats = [
            'total' => Report::count(),
            'baru' => Report::where('status', 'baru')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', compact('reports', 'stats'));
    }

    /**
     * Semua Laporan - Tampilkan semua laporan dengan filter & pagination
     */
    public function index(Request $request)
    {
        // Filter berdasarkan status jika ada
        $query = Report::with(['user', 'admin'])->latest();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(15);

        // Statistik semua laporan
        $stats = [
            'total' => Report::count(),
            'baru' => Report::where('status', 'baru')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'stats'));
    }

    /**
     * Tampilkan detail laporan
     */
    public function show(Report $report)
    {
        // Load relasi user dan admin
        $report->load(['user', 'admin']);

        return view('admin.reports.show', compact('report'));
    }

    /**
     * Tampilkan form untuk menanggapi laporan
     */
    public function edit(Report $report)
    {
        return view('admin.reports.edit', compact('report'));
    }

    /**
     * Update status dan tanggapan laporan
     */
    public function update(Request $request, Report $report)
    {
        // Validasi
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
            'tanggapan' => 'required|string|min:10',
        ], [
            'status.required' => 'Status wajib dipilih',
            'status.in' => 'Status tidak valid',
            'tanggapan.required' => 'Tanggapan wajib diisi',
            'tanggapan.min' => 'Tanggapan minimal 10 karakter',
        ]);

        // Update laporan
        $report->update([
            'status' => $validated['status'],
            'tanggapan' => $validated['tanggapan'],
            'admin_id' => Auth::id(), // Simpan admin yang menanggapi
            'tanggapan_at' => now(),
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Tanggapan berhasil disimpan!');
    }

    /**
     * Update status laporan (quick action tanpa form)
     */
    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_id' => Auth::id(),
            'tanggapan_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Status laporan berhasil diperbarui!');
    }

    /**
     * Hapus laporan (hanya untuk laporan spam/tidak valid)
     */
    public function destroy(Report $report)
    {
        // Hapus foto jika ada
        if ($report->bukti_foto && \Storage::disk('public')->exists($report->bukti_foto)) {
            \Storage::disk('public')->delete($report->bukti_foto);
        }

        $report->delete();

        return redirect()
            ->route('admin.reports.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}