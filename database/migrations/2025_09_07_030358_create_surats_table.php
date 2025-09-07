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
        Schema::create('surats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('penduduk_id');
            $table->uuid('user_id')->nullable();
            $table->uuid('jenis_surat_id');
            $table->text('permasalahan');
            $table->text('lampiran');

            $table->enum('status', ['pending', 'selesai', 'ditolak'])->default('pending');
            $table->text('catatan_pegawai')->nullable();
            $table->text('lampiran_pegawai')->nullable();

            $table->string('diperbarui_oleh')->nullable();
            
            $table->foreign('penduduk_id')->references('id')->on('penduduks')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('jenis_surat_id')->references('id')->on('jenis_surats')->onDelete('cascade');
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
