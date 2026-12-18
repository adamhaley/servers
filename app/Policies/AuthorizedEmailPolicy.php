<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Hides Prism's "Admin access" screen. This site signs admins in by `is_admin`, not by Prism's
 * allow-list, so an entry there would admit no one.
 */
class AuthorizedEmailPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return false;
    }
}
