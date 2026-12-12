<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProjectStack;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A client's project. `slug` is the one name used for its agent service, preview and vault
 * folder; `factory_enabled` onboards it into the Software Factory.
 */
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $guarded = [];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'stack' => ProjectStack::class,
            'factory_enabled' => 'boolean',
        ];
    }
}
