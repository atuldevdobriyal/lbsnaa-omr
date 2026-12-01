<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Candidate list per exam: roll number -> name, used to name scanned sheets automatically
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->string('roll_number', 20);
            $table->string('name', 150);
            $table->timestamps();
            $table->unique(['exam_id', 'roll_number']);
        });

        Schema::table('sheets', function (Blueprint $table) {
            $table->string('file_hash', 40)->nullable()->index()->after('path');
            $table->json('roll_detail')->nullable()->after('roll_number');
            $table->string('name_source', 10)->nullable()->after('candidate_name'); // file | list | manual
        });
    }

    public function down(): void
    {
        Schema::table('sheets', function (Blueprint $table) {
            $table->dropColumn(['file_hash', 'roll_detail', 'name_source']);
        });
        Schema::dropIfExists('candidates');
    }
};
