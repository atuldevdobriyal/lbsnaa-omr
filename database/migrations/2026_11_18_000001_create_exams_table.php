<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('exam_date')->nullable();
            $table->unsignedSmallInteger('total_questions')->default(150);
            $table->decimal('marks_correct', 6, 2)->default(1);
            $table->decimal('marks_wrong', 6, 2)->default(0);
            $table->json('answer_key')->nullable(); // {"default":[...150], "A":[...], ...}
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
