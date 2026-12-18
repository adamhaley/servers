<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Admins now sign in through Prism's allow-list: each `is_admin` user becomes an active Admin
 * entry, and the site's own admin flag and Google id go.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach (DB::table('users')->where('is_admin', true)->pluck('email') as $email) {
            DB::table('authorized_emails')->updateOrInsert(
                ['email' => Str::lower(trim($email))],
                ['role' => 'admin', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['is_admin', 'google_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_admin')->default(false)->after('password');
            $table->string('google_id')->nullable()->unique()->after('email');
        });

        DB::table('users')
            ->whereIn('email', DB::table('authorized_emails')->where('role', 'admin')->where('is_active', true)->pluck('email'))
            ->update(['is_admin' => true]);
    }
};
