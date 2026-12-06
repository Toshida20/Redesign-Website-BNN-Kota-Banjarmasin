<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KontakController extends Controller
{
    /**
     * Tampilkan halaman formulir Kontak Publik.
     */
    public function index()
    {
        return view('layouts.kontak.kontak');
    }

    /**
     * Simpan pesan dari formulir kontak ke basis data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subyek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ], [
            'subyek.required' => 'Subyek pesan wajib diisi.',
            'pesan.required' => 'Isi pesan wajib diisi.',
        ]);

        $user = Auth::user();

        ContactMessage::create([
            'user_id' => $user ? $user->id : null,
            'name' => $user ? $user->name : 'Masyarakat',
            'email' => $user ? $user->email : 'masyarakat@bnn.go.id',
            'subyek' => $request->subyek,
            'pesan' => $request->pesan,
        ]);

        return redirect()->route('kontak')->with('success', 'Pesan Anda telah berhasil dikirim ke Layanan Kontak BNN Kota Banjarmasin.');
    }
}
