<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Lets a user into the admin panel, creating the user first (asking for a name and password) if
 * nobody has that email yet. The admin flag can't be set from a form.
 */
#[Signature('app:make-user-admin {email : The admin\'s email}')]
#[Description('Create an admin user, or let an existing user into the admin panel')]
class MakeUserAdminCommand extends Command
{
    public function handle(): int
    {
        $email = (string) $this->argument('email');

        $user = User::query()->firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->fill([
                'name' => text('Name', required: true),
                'password' => password('Password', required: true, validate: ['min:12']),
            ]);
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info("{$email} can now sign in at ".url('/admin').'.');

        return self::SUCCESS;
    }
}
