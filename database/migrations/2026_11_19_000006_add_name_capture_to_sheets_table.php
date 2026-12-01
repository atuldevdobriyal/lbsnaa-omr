<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sheets', function (Blueprint $table) {
            $table->string('name_image')->nullable()->after('name_source');   // picture of the handwritten name box
            $table->string('name_read', 60)->nullable()->after('name_image'); // name read from the name grid (custom sheets)
        });
    }

    public function down(): void
    {
        Schema::table('sheets', function (Blueprint $table) {
            $table->dropColumn(['name_image', 'name_read']);
        });
    }
};
