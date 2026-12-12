<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * Lets a user into the admin panel. Create the user first with `make:filament-user`; the admin
 * flag can't be set from a form.
 */
#[Signature('app:make-user-admin {email : The email of an existing user}')]
#[Description('Let an existing user into the admin panel')]
class MakeUserAdminCommand extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error("No user has the email {$this->argument('email')}.");

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info("{$user->email} can now use the admin panel.");

        return self::SUCCESS;
    }
}
