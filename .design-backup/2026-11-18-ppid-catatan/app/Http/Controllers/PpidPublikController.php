<?php

namespace App\Http\Controllers;

use App\Models\PpidReport;

/**
 * Wadah publik /ppid. Setiap panel hanya menampilkan postingan terbit buatan Author di
 * menunya masing-masing; panel yang belum berisi menampilkan keterangan kosong.
 */
class PpidPublikController extends Controller
{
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
