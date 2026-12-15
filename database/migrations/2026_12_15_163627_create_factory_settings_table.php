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
        Schema::create('factory_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('copy_files');
            $table->json('setup');
            $table->json('full_suite');
            $table->json('cleanup');
            $table->json('acceptance_prefixes');
            $table->text('acceptance_help')->nullable();
            $table->text('conventions')->nullable();
            $table->text('planner_notes')->nullable();
            $table->json('mcp_servers');
            $table->unsignedSmallInteger('preview_port')->unique();
            $table->string('preview_url');
            $table->boolean('design_enabled')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factory_settings');
    }
};
