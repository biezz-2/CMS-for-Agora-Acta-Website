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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subdomain', 100)->unique();
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('theme_primary', 7)->default('#000000');
            $table->string('theme_accent', 7)->default('#FFD700');
            $table->boolean('is_active')->default(true);
            $table->text('gemini_api_key')->nullable();
            $table->text('gemini_prompt')->nullable();
            $table->boolean('ai_enabled')->default(false);
            $table->timestamps();

            $table->index('subdomain');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
