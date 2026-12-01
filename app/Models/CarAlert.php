<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'make',
        'model',
        'year_from',
        'year_to',
        'price_from',
        'price_to',
    ];

    protected function casts(): array
    {
        return [
            'year_from' => 'integer',
            'year_to' => 'integer',
            'price_from' => 'decimal:2',
            'price_to' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function matches(Listing $listing): bool
    {
        return $this->matchesMakeAndModel($listing)
            && $this->matchesYear($listing)
            && $this->matchesPrice($listing);
    }

    private function matchesMakeAndModel(Listing $listing): bool
    {
        return strtolower($this->make) === strtolower($listing->make)
            && strtolower($this->model) === strtolower($listing->model);
    }

    private function matchesYear(Listing $listing): bool
    {
        return ($this->year_from === null || $listing->year >= $this->year_from)
            && ($this->year_to === null || $listing->year <= $this->year_to);
    }

    private function matchesPrice(Listing $listing): bool
    {
        return ($this->price_from === null || (float) $listing->price >= (float) $this->price_from)
            && ($this->price_to === null || (float) $listing->price <= (float) $this->price_to);
    }
}
