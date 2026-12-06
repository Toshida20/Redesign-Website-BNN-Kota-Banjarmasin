<?php

namespace App\Http\Controllers;

use App\Models\PpidReport;

/**
 * Wadah publik /ppid. Setiap panel hanya menampilkan postingan terbit buatan Author di
 * menunya masing-masing; panel yang belum berisi menampilkan keterangan kosong.
 */
class PpidPublikController extends Controller
{
    public function lihat(PpidReport $report)
    {
        $report->load('category');
        if (\Illuminate\Support\Facades\Auth::check() && $report->category) {
            \App\Models\ContentNotificationRead::markAsSeen(\Illuminate\Support\Facades\Auth::user(), $report->category);
        }

        return view('layouts.ppid.ppid', [
            'report' => $report,
            'postinganPpid' => PpidReport::kelompokPerPanel(collect([$report])),
            'modeLihat' => true,
            'catatanPos' => $report->notes()->with('user.role')->oldest()->get(),
        ]);
    }

    public function index()
    {
        $postinganPpid = PpidReport::kelompokPerPanel(
            PpidReport::with('category')
                ->where('status', 'published')
                ->orderByRaw('COALESCE(published_at, created_at) DESC')
                ->get()
        );

        return view('layouts.ppid.ppid', compact('postinganPpid'));
    }
}
