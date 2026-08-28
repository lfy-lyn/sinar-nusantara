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
        Schema::create('transfer_gudangs', function (Blueprint $table) {
            $table->id();
            $table->string('no_refrensi')->unique();
            $table->foreignId('gudang_asal')->constrained('gudangs')->onUpdate('cascade');
            $table->foreignId('gudang_tujuan')->constrained('gudangs')->onUpdate('cascade');
            $table->foreignId('user_id')->constrained()->onUpdate('cascade');
            $table->date('tanggal');
            $table->enum('status', ['aktif', 'dibatalkan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_gudangs');
    }
};
