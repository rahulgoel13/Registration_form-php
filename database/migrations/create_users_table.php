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
        Schema::create('users', function (Blueprint $table) {
            // Default Laravel columns
            $table->id(); // Auto-incrementing primary key (e.g., 1, 2, 3...)

            // Your form fields
            $table->string('name');
            $table->string('email')->unique(); // 'unique' ensures no two users can have the same email
            $table->string('phone', 20)->nullable(); // Stored as text; 'nullable' means it's optional
            $table->text('address'); // 'text' type for potentially long addresses
            $table->string('password'); // Laravel will store a secure hash here, not plain text

            // Recommended Laravel columns
            $table->rememberToken(); // For "remember me" functionality
            $table->timestamps(); // Automatically adds `created_at` and `updated_at` columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};