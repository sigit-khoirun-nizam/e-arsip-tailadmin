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
        Schema::create('korin_disposisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('korin_id')->constrained('korins')->cascadeOnDelete();
            $table->foreignId('dari_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('ke_user_id')->constrained('users')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->string('status');
            $table->timestamp('tanggal_disposisi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('korin_disposisis');
    }
};
