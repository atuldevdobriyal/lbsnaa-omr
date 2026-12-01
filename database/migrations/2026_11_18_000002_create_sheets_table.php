<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->string('upload_name');
            $table->string('path');
            $table->unsignedSmallInteger('page')->default(1);
            $table->string('candidate_name')->nullable();
            $table->string('roll_number', 20)->nullable()->index();
            $table->string('series', 1)->nullable();
            $table->json('answers')->nullable();
            $table->json('fills')->nullable();
            $table->json('review')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending|processing|processed|review|verified|failed
            $table->text('error')->nullable();
            $table->unsignedSmallInteger('correct')->default(0);
            $table->unsignedSmallInteger('wrong')->default(0);
            $table->unsignedSmallInteger('multiple')->default(0);
            $table->unsignedSmallInteger('blank')->default(0);
            $table->unsignedSmallInteger('max_questions')->default(0);
            $table->decimal('score', 8, 2)->default(0);
            $table->decimal('percentage', 6, 2)->default(0);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sheets');
    }
};
