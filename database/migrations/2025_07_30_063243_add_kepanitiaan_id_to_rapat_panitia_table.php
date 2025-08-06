<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rapat_panitia', function (Blueprint $table) {
            $table->foreignId('kepanitiaan_id')->after('id')->constrained('kepanitiaan')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rapat_panitia', function (Blueprint $table) {
            //
        });
    }
};
