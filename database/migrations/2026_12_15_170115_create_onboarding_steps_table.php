<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('onboarding_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('status');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'type']);
        });

        Schema::table('factory_settings', function (Blueprint $table) {
            $table->json('preview_emails')->default(new Expression('(JSON_ARRAY())'))->after('preview_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factory_settings', function (Blueprint $table) {
            $table->dropColumn('preview_emails');
        });

        Schema::dropIfExists('onboarding_steps');
    }
};
