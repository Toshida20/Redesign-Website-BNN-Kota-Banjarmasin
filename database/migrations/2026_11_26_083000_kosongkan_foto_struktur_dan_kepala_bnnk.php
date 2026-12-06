<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('organization_members')
            ->where('kategori', 'struktur')
            ->update(['foto' => null]);

        DB::table('bnn_leaders')
            ->update(['foto' => null]);
    }

    public function down(): void
    {
        // Tidak perlu revert
    }
};
