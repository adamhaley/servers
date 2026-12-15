<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProjectStack;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * A client's project. `slug` is the one name used for its agent service, preview and vault
 * folder; `factory_enabled` onboards it into the Software Factory, starting from its stack's
 * default settings. Turning it off keeps the settings for next time.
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

    /** @return HasOne<FactorySettings, $this> */
    public function factorySettings(): HasOne
    {
        return $this->hasOne(FactorySettings::class);
    }

    protected static function booted(): void
    {
        static::saved(function (Project $project): void {
            if ($project->factory_enabled && $project->factorySettings()->doesntExist()) {
                $project->factorySettings()->create([
                    ...$project->stack->factoryDefaults(),
                    'preview_port' => FactorySettings::nextPreviewPort(),
                    'preview_url' => "https://{$project->slug}-preview.".config('factory.preview_domain'),
                ]);
            }
        });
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
