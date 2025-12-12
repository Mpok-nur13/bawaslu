<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create folders table
        Schema::create('regulation_document_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Add folder_id to regulation_documents
        Schema::table('regulation_documents', function (Blueprint $table) {
            $table->foreignId('folder_id')->nullable()->after('menu_id')->constrained('regulation_document_folders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('regulation_documents', function (Blueprint $table) {
            $table->dropForeign(['folder_id']);
            $table->dropColumn('folder_id');
        });
        
        Schema::dropIfExists('regulation_document_folders');
    }
};
