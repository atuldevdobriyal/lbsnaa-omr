<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            // links to the LBSNAA master tables (kept as plain ids: they live in another database)
            $table->unsignedBigInteger('course_master_pk')->nullable()->after('course')->index();
            $table->unsignedBigInteger('drive_component_map_id')->nullable()->after('course_master_pk')->index();
            $table->unsignedBigInteger('examination_drive_id')->nullable()->after('drive_component_map_id')->index();
            $table->unsignedBigInteger('subject_master_pk')->nullable()->after('examination_drive_id')->index();
            $table->unsignedBigInteger('component_master_pk')->nullable()->after('subject_master_pk')->index();
            $table->string('subject_name', 200)->nullable()->after('component_master_pk');
            $table->string('component_name', 100)->nullable()->after('subject_name');
            $table->string('exam_mode', 30)->nullable()->after('component_name');
            $table->string('exam_type', 30)->nullable()->after('exam_mode');
            $table->decimal('max_marks', 6, 2)->nullable()->after('marks_wrong');
            $table->decimal('passing_marks', 6, 2)->nullable()->after('max_marks');
        });
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['course_master_pk', 'drive_component_map_id', 'examination_drive_id', 'subject_master_pk',
                'component_master_pk', 'subject_name', 'component_name', 'exam_mode', 'exam_type', 'max_marks', 'passing_marks']);
        });
    }
};
