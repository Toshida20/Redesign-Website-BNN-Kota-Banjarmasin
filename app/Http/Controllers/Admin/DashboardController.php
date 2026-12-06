<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Daftar nama bulan dalam bahasa Indonesia
     */
    protected array $bulanList = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function index(Request $request)
    {
        // Query akun petugas staf (hanya role admin gabungan, tidak menyertakan super_admin)
        $query = User::whereHas('role', function ($q) {
            $q->where('name', 'admin');
        })->where('id', '!=', Auth::id())->with('role');

        // Filter Pencarian Teks
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter Role Petugas
        if ($request->filled('role') && $request->role !== 'all' && $request->role !== 'Semua Akun Petugas') {
            $roleFilter = strtolower(trim($request->role));
            $query->whereHas('role', function ($q) use ($roleFilter) {
                $q->where('name', $roleFilter);
            });
        }

        // Filter Bulan Pembuatan
        if ($request->filled('bulan') && is_numeric($request->bulan) && (int)$request->bulan > 0) {
            $query->whereMonth('created_at', (int)$request->bulan);
        }

        // Filter Tahun Pembuatan
        if ($request->filled('tahun') && is_numeric($request->tahun) && (int)$request->tahun > 0) {
            $query->whereYear('created_at', (int)$request->tahun);
        }

        // Pengurutan Tanggal Pembuatan (Terlama: asc, Terbaru: desc)
        $sortOrder = strtolower($request->input('order', 'asc'));
        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }

        if ($sortOrder === 'desc') {
            $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
        } else {
            $query->orderBy('created_at', 'asc')->orderBy('id', 'asc');
        }

        $users = $query->get();

        // Format tanggal bahasa Indonesia dan simpan timestamp untuk pengurutan instan
        foreach ($users as $user) {
            $d = Carbon::parse($user->created_at ?? now());
            $monthNum = (int)$d->format('m');
            $monthName = $this->bulanList[$monthNum] ?? $d->format('F');
            $user->formatted_created_at = $d->format('d') . ' ' . $monthName . ' ' . $d->format('Y');
            $user->raw_timestamp = $d->timestamp;
        }

        $roles = Role::where('name', 'admin')->get();

        // Dropdown values
        $selectedRole = $request->input('role', 'Semua Akun Petugas');
        $selectedBulan = (int)$request->input('bulan', 10); // Default Oktober (10) sesuai mockup
        $selectedTahun = (int)$request->input('tahun', 2026); // Default 2026 sesuai mockup
        $searchTerm = $request->input('search', '');

        return view('admin.dashboard', [
            'users'         => $users,
            'roles'         => $roles,
            'bulanList'     => $this->bulanList,
            'selectedRole'  => $selectedRole,
            'selectedBulan' => $selectedBulan,
            'selectedTahun' => $selectedTahun,
            'searchTerm'    => $searchTerm,
            'sortOrder'     => $sortOrder,
        ]);
    }
}
