<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('plans')
            ->where('slug', 'premium-bulanan')
            ->where('price', 99000)
            ->update(['price' => 50000, 'updated_at' => now()]);

        DB::table('plans')
            ->where('slug', 'premium-tahunan')
            ->where('price', 790000)
            ->update(['price' => 500000, 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('plans')
            ->where('slug', 'premium-bulanan')
            ->where('price', 50000)
            ->update(['price' => 99000, 'updated_at' => now()]);

        DB::table('plans')
            ->where('slug', 'premium-tahunan')
            ->where('price', 500000)
            ->update(['price' => 790000, 'updated_at' => now()]);
    }
};
