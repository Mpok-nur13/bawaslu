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
        Schema::create('page_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_form_id')->constrained()->onDelete('cascade');
            $table->string('label');
            $table->string('name');
            $table->string('type')->default('text'); // text, textarea, email, number, tel, file, select, radio, checkbox
            $table->string('placeholder')->nullable();
            $table->json('options')->nullable(); // For select, radio, checkbox
            $table->json('validation_rules')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_required')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_form_fields');
    }
};
