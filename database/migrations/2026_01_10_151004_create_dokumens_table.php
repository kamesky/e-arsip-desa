<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('nomor_dokumen')->unique();
            $table->string('kategori'); // Surat, SK, Laporan, dll
            $table->string('jenis_file'); // pdf, doc, xls, jpg
            $table->string('file_path');
            $table->string('file_size')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('aktif'); // aktif, arsip, hapus
            $table->date('tanggal_upload');
            $table->date('tanggal_dokumen');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};