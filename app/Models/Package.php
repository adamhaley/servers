<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A hosting package on the pricing cards. `directadmin_package` is the package of the same
 * name in DirectAdmin; prices are in cents, per month.
 */
class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory;

    protected $guarded = [];

    /**
     * The active packages, in the order the pricing cards show them.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function onSale(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order');
    }

    /** The monthly price as shown on the cards, such as `$4.99`, or `$5` for whole dollars. */
    public function formattedPrice(): string
    {
        return '$'.number_format($this->price_cents / 100, $this->price_cents % 100 === 0 ? 0 : 2);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
