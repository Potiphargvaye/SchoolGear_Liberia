<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropUnique('admissions_admission_number_unique');
            $table->unique(['school_id', 'admission_number'], 'admissions_school_id_admission_number_unique');
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropUnique('admissions_school_id_admission_number_unique');
            $table->unique('admission_number', 'admissions_admission_number_unique');
        });
    }
};