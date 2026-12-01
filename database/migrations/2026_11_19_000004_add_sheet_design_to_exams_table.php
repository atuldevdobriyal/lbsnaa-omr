<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->json('sheet_design')->nullable()->after('key_scan_path');   // settings of a custom sheet
            $table->json('sheet_template')->nullable()->after('sheet_design');  // bubble positions read by the scanner
        });
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['sheet_design', 'sheet_template']);
        });
    }
};
