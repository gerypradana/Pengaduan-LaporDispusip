<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Report;

class LaporanController extends Controller
{
    public function exportPdf()
    {
        $laporan = Report::with('user')->oldest()->get();

        $tanggalAwal = $laporan->first()?->created_at?->format('d-m-Y') ?? '-';
        $tanggalAkhir = $laporan->last()?->created_at?->format('d-m-Y') ?? '-';

        $pdf = Pdf::loadView('superadmin.reports.pdf', compact('laporan', 'tanggalAwal', 'tanggalAkhir'));

        return $pdf->download('laporan_pengaduan.pdf');
    }
}
