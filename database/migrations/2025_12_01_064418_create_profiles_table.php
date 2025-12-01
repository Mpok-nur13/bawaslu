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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'profile' atau 'structure'
            $table->string('name');
            $table->string('position')->nullable(); // Jabatan
            $table->string('phone')->nullable(); // Nomor HP
            $table->string('email')->nullable();
            $table->string('photo')->nullable(); // Path foto
            $table->text('description')->nullable();
            $table->string('education')->nullable(); // Pendidikan
            $table->string('nip')->nullable(); // NIP untuk pegawai
            $table->integer('order')->default(0); // Urutan tampilan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
