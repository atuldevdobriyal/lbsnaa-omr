<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sheets', function (Blueprint $table) {
            $table->string('ot_code', 12)->nullable()->index()->after('roll_detail');
            $table->json('ot_detail')->nullable()->after('ot_code');
            $table->string('upload_series', 1)->nullable()->after('series'); // series chosen when uploading a batch
        });
    }

    public function down(): void
    {
        Schema::table('sheets', function (Blueprint $table) {
            $table->dropColumn(['ot_code', 'ot_detail', 'upload_series']);
        });
    }
};
