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
        Schema::create('korins', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nomor_surat');
            $table->date('tanggal_surat');
            $table->string('perihal');
            $table->text('isi');
            $table->foreignId('unit_pengirim_id')->constrained('units')->restrictOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['Baru', 'Pending', 'Selesai', 'Ditolak']);
            $table->string('file_path')->nullable();
            $table->boolean('is_esign')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('nomor_surat');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('korins');
    }
};
