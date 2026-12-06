<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LayananKontakController extends Controller
{
    /**
     * Tampilkan halaman daftar pesan Layanan Kontak Admin.
     */
    public function index(Request $request)
    {
        // Jika data kosong, otomatis isi sampel awal persis sesuai mockup
        if (ContactMessage::count() === 0) {
            ContactMessage::create([
                'name' => 'Junet',
                'email' => 'freejpgtopng1@gmail.com',
                'subyek' => 'Perihal Narasumber untuk kegiatan di SMPN 4 Banjarmasin',
                'pesan' => 'Kami ingin salahsatu anggota dari BNNK Banjarmasin yang bersedia untuk jadi narasumber',
                'created_at' => Carbon::create(2026, 10, 20, 8, 30, 0),
            ]);

            ContactMessage::create([
                'name' => 'Udin',
                'email' => 'freejpgtopng3@gmail.com',
                'subyek' => 'Perihal Narasumber untuk kegiatan di SMPN 4 Banjarmasin',
                'pesan' => 'Kami ingin salahsatu anggota dari BNNK Banjarmasin yang bersedia untuk jadi narasumber',
                'created_at' => Carbon::create(2026, 10, 20, 9, 15, 0),
            ]);
        }

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $searchTerm = $request->input('search');
        $selectedBulan = $request->has('bulan') ? (int) $request->input('bulan') : 10;
        $selectedTahun = $request->has('tahun') ? (int) $request->input('tahun') : 2026;
        $sortOrder = $request->input('order', 'desc');

        $query = ContactMessage::query();

        // Pencarian kata kunci
        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhere('subyek', 'like', "%{$searchTerm}%")
                  ->orWhere('pesan', 'like', "%{$searchTerm}%");
            });
        }

        // Filter Bulan
        if ($selectedBulan && $selectedBulan > 0) {
            $query->whereMonth('created_at', $selectedBulan);
        }

        // Filter Tahun
        if ($selectedTahun && $selectedTahun > 0) {
            $query->whereYear('created_at', $selectedTahun);
        }

        // Pengurutan Tanggal
        $query->orderBy('created_at', $sortOrder === 'asc' ? 'asc' : 'desc');

        $contacts = $query->paginate(8)->appends($request->query());

        // Format tanggal Indonesia
        $contacts->getCollection()->transform(function ($item) {
            $date = Carbon::parse($item->created_at);
            $bulanIndo = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $item->formatted_date = $date->format('j') . ' ' . ($bulanIndo[(int) $date->format('n')] ?? $date->format('F')) . ' ' . $date->format('Y');
            $item->raw_timestamp = $date->timestamp;
            return $item;
        });

        return view('admin.layanan-kontak.layanan-kontak', compact(
            'contacts',
            'bulanList',
            'selectedBulan',
            'selectedTahun',
            'searchTerm',
            'sortOrder'
        ));
    }

    /**
     * Hapus pesan kontak.
     */
    public function destroy(ContactMessage $contact)
    {
        $contact->delete();

        return redirect()->route('admin.layanan-kontak.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
