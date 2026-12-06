<?php

namespace App\Http\Controllers;

use App\Models\StatisticReport;
use Illuminate\Support\Facades\Auth;

class LaporanStatistikController extends Controller
{
    /**
     * Tampilan Halaman LHKPN Utama (INFORMASI > LKHPN)
     */
    public function index()
    {
        $lhkpnTerkiniList = StatisticReport::where('status', 'published')
            ->orderByDesc('published_at')
            ->take(5)
            ->get()
            ->map(function ($report) {
                return [
                    'image' => $report->thumbnail ? ltrim($report->thumbnail, '/') : 'images/bnn-featured-thumbnail.jpg',
                    'title' => $report->title,
                    'date' => BeritaController::formatTanggal($report->published_at ?? $report->created_at),
                    'link' => route('lhkpn.report.show', $report->slug),
                ];
            })->all();

        $lhkpnPopulerList = StatisticReport::where('status', 'published')
            ->orderByDesc('views_count')
            ->take(5)
            ->get()
            ->map(function ($report) {
                return [
                    'image' => $report->thumbnail ? ltrim($report->thumbnail, '/') : 'images/bnn-featured-thumbnail.jpg',
                    'title' => $report->title,
                    'date' => BeritaController::formatTanggal($report->published_at ?? $report->created_at),
                    'link' => route('lhkpn.report.show', $report->slug),
                ];
            })->all();

        return view('layouts.ppid.lhkpn.lhkpn', compact('lhkpnTerkiniList', 'lhkpnPopulerList'));
    }

    /**
     * Tautan /lhkpn-report tanpa slug selalu menuju laporan statistik terbit terbaru,
     * sehingga seluruh tautan lama di halaman daftar tetap hidup.
     */
    public function terbaru()
    {
        $report = StatisticReport::where('status', 'published')
            ->orderByDesc('published_at')
            ->firstOrFail();

        return redirect()->route('lhkpn.report.show', $report->slug);
    }

    /**
     * Halaman wadah laporan LHKPN. Isinya urutan section dari basis data atau konten TinyMCE.
     */
    public function show(string $slug)
    {
        $report = StatisticReport::with(['sections.items', 'user'])
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        $report->increment('views_count');

        return view('layouts.ppid.lhkpn.lhkpn-report', [
            'report' => $report,
            'sections' => $report->sections,
            'penulis' => $report->user?->name ?? 'Admin BNNK',
            'tanggal' => BeritaController::formatTanggal($report->published_at ?? $report->created_at),
            'catatanPos' => Auth::check() && Auth::user()->isStaff()
                ? $report->notes()->with('user.role')->get()
                : collect(),
        ]);
    }
}
