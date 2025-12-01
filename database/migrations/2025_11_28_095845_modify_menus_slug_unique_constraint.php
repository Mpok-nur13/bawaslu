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
        Schema::table('menus', function (Blueprint $table) {
            // Drop existing unique constraint on slug
            $table->dropUnique(['slug']);
            
            // Add composite unique constraint: slug must be unique only for parent menus (where parent_id is NULL)
            // Submenus can have duplicate slugs as long as they have different parents
            // Note: This is handled in application logic since MySQL doesn't support partial unique indexes easily
        });
        
        // Add index for better query performance
        Schema::table('menus', function (Blueprint $table) {
            $table->index(['parent_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Drop the composite index
            $table->dropIndex(['parent_id', 'slug']);
            
            // Restore unique constraint on slug
            $table->unique('slug');
        });
    }
};

