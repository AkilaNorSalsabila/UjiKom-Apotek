<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('krs', function (Blueprint $table) {
        // Menambah kolom status dengan default 'Pending'
        $table->enum('status', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('krs', function (Blueprint $table) {
            //
        });
    }
};
