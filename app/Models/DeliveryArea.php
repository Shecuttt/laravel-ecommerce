<?php

namespace App\Models;

use Database\Factories\DeliveryAreaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'shipping_fee', 'is_active'])]
class DeliveryArea extends Model
{
    /** @use HasFactory<DeliveryAreaFactory> */
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [
            'shipping_fee' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<DeliveryArea>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
