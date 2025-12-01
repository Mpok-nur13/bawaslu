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
        Schema::create('regulations', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul regulasi
            $table->string('number')->nullable(); // Nomor regulasi (misal: UU No. 7 Tahun 2017)
            $table->enum('type', ['undang-undang', 'pkpu', 'perbawaslu', 'kpt', 'putusan-mk', 'peraturan-lain']); // Jenis regulasi
            $table->text('description')->nullable(); // Deskripsi singkat
            $table->string('file_path')->nullable(); // Path file PDF
            $table->string('file_name')->nullable(); // Nama file asli
            $table->integer('file_size')->nullable(); // Ukuran file dalam bytes
            $table->date('issued_date')->nullable(); // Tanggal terbit
            $table->string('issued_by')->nullable(); // Diterbitkan oleh
            $table->boolean('is_active')->default(true); // Status aktif
            $table->integer('download_count')->default(0); // Jumlah download
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User yang upload
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('type');
            $table->index('is_active');
            $table->index('issued_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regulations');
    }
};
