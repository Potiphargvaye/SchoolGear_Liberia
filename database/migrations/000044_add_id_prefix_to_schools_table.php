<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('id_prefix', 8)->nullable()->unique()->after('short_name');
        });

        // Edmol – Matadi Baptist High School keeps its historic prefix.
        DB::table('schools')
            ->where('registration_id', 'SGL/2026/001')
            ->whereNull('id_prefix')
            ->update(['id_prefix' => 'EMMMBHS']);
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('id_prefix');
        });
    }
};

