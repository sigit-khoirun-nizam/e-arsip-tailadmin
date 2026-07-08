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
        Schema::create('incoming_letters', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('no_surat');
            $table->date('tanggal');
            $table->foreignId('pengirim_id')->constrained('pengirims')->restrictOnDelete();
            $table->string('referensi')->nullable();
            $table->text('tentang');
            $table->enum('status', ['baru', 'diproses', 'selesai']);
            $table->text('disposisi')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('no_surat');
            $table->index('tanggal');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incoming_letters');
    }
};
