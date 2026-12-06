<?php

namespace App\Http\Controllers;

use App\Models\LhkpnReport;

class LhkpnLaporanController extends Controller
{
    /**
     * Halaman laporan LHKPN yang isinya tabel dokumen (NO / NAMA DOKUMEN / FILE / KETERANGAN),
     * dibaca dari lhkpn_tables dan lhkpn_documents.
     */
    public function show(string $slug)
    {
        $report = LhkpnReport::with(['tables.documents', 'categories', 'user'])
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('layouts.ppid.lhkpn.lhkpn-laporan', [
            'report' => $report,
            'tables' => $report->tables,
            'penulis' => $report->user?->name ?? 'Admin BNNK',
            'tanggal' => BeritaController::formatTanggal($report->published_at ?? $report->created_at),
        ]);
    }
}
