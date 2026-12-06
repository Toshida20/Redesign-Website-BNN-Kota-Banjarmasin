<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $bulanMap = [
            'januari' => 1, 'jan' => 1,
            'februari' => 2, 'feb' => 2,
            'maret' => 3, 'mar' => 3,
            'april' => 4, 'apr' => 4,
            'mei' => 5,
            'juni' => 6, 'jun' => 6,
            'juli' => 7, 'jul' => 7,
            'agustus' => 8, 'agu' => 8, 'agt' => 8,
            'september' => 9, 'sep' => 9,
            'oktober' => 10, 'okt' => 10,
            'november' => 11, 'nov' => 11,
            'desember' => 12, 'des' => 12,
        ];

        $leaders = DB::table('bnn_leaders')->select('id', 'tanggal_lahir')->get();
        foreach ($leaders as $leader) {
            $raw = trim((string) ($leader->tanggal_lahir ?? ''));
            if ($raw === '') {
                DB::table('bnn_leaders')->where('id', $leader->id)->update(['tanggal_lahir' => null]);
                continue;
            }

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
                continue;
            }

            $parsed = null;
            if (preg_match('/^(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})$/', $raw, $m)) {
                $day = (int) $m[1];
                $monthKey = strtolower($m[2]);
                $year = (int) $m[3];
                if (isset($bulanMap[$monthKey]) && checkdate($bulanMap[$monthKey], $day, $year)) {
                    $parsed = sprintf('%04d-%02d-%02d', $year, $bulanMap[$monthKey], $day);
                }
            } else {
                try {
                    $parsed = Carbon::parse($raw)->format('Y-m-d');
                } catch (\Throwable $e) {
                    $parsed = null;
                }
            }

            DB::table('bnn_leaders')->where('id', $leader->id)->update(['tanggal_lahir' => $parsed]);
        }

        Schema::table('bnn_leaders', function (Blueprint $table) {
            $table->date('tanggal_lahir')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('bnn_leaders', function (Blueprint $table) {
            $table->string('tanggal_lahir')->nullable()->change();
        });
    }
};
