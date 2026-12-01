<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            // earlier sheet layouts of this exam, so sheets printed before a design change can still be read
            $table->json('sheet_design_history')->nullable()->after('sheet_template');
        });
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn('sheet_design_history');
        });
    }
};
