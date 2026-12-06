<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Tampilkan halaman pengaturan tema warna dashboard admin.
     */
    public function themeColor()
    {
        return view('admin.pengaturan.theme-color');
    }
}
