<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['alpha', 'sample_count', 'parameters', 'metrics', 'is_active', 'trained_at'])]
class NaiveBayesModel extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'alpha' => 'float',
            'parameters' => 'array',
            'metrics' => 'array',
            'is_active' => 'boolean',
            'trained_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Screening, $this>
     */
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }
}
