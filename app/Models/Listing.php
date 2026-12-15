<?php

namespace App\Models;

use App\Notifications\NewListingMatchesAlert;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'make',
        'model',
        'year',
        'price',
        'old_price',
        'fuel_type',
        'mileage',
        'description',
        'vin',
        'car_number',
        'phone',
        'vehicle_type',
        'engine_volume',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'year' => 'integer',
            'mileage' => 'integer',
            'engine_volume' => 'decimal:1',
        ];
    }

    public function getPriceDropPercentAttribute(): ?int
    {
        if (!$this->old_price || $this->old_price <= $this->price) {
            return null;
        }

        return (int) round((($this->old_price - $this->price) / $this->old_price) * 100);
    }

    public function updateWithPriceTracking(array $data): void
    {
        $oldPrice = (float) $this->price;
        $newPrice = (float) $data['price'];

        if ($newPrice < $oldPrice) {
            $data['old_price'] = $oldPrice;
        } elseif ($newPrice > $oldPrice) {
            $data['old_price'] = null;
        }

        $this->update($data);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['vehicle_type'] ?? null, fn ($q, $vt) => $q->where('vehicle_type', $vt))
            ->when($filters['make'] ?? null, fn ($q, $make) => $q->where('make', 'like', "%{$make}%"))
            ->when($filters['year_from'] ?? null, fn ($q, $year) => $q->where('year', '>=', $year))
            ->when($filters['year_to'] ?? null, fn ($q, $year) => $q->where('year', '<=', $year))
            ->when($filters['fuel_type'] ?? null, fn ($q, $ft) => $q->where('fuel_type', $ft))
            ->when($filters['price_from'] ?? null, fn ($q, $price) => $q->where('price', '>=', $price))
            ->when($filters['price_to'] ?? null, fn ($q, $price) => $q->where('price', '<=', $price))
            ->when($filters['mileage_from'] ?? null, fn ($q, $km) => $q->where('mileage', '>=', $km))
            ->when($filters['mileage_to'] ?? null, fn ($q, $km) => $q->where('mileage', '<=', $km))
            ->when($filters['engine_from'] ?? null, fn ($q, $vol) => $q->where('engine_volume', '>=', $vol))
            ->when($filters['engine_to'] ?? null, fn ($q, $vol) => $q->where('engine_volume', '<=', $vol));
    }

    public function similarListings(): Builder
    {
        return self::query()
            ->where('make', $this->make)
            ->where('model', $this->model)
            ->whereBetween('year', [$this->year - 2, $this->year + 2])
            ->where('id', '!=', $this->id);
    }

    public function fairPriceEvaluation(): array
    {
        $count = $this->similarListings()->count();

        if ($count < 3) {
            return [
                'status' => 'nav_datu',
                'average' => null,
                'diff_percent' => null,
                'count' => $count,
                'average_text' => '',
                'diff_text' => '',
                'box_classes' => 'border-gray-200 bg-gray-50 text-gray-700',
            ];
        }

        $average = (float) $this->similarListings()->avg('price');
        $diffPercent = $this->priceDiffPercent($average);
        $status = self::statusFromDiff($diffPercent);

        return [
            'status' => $status,
            'average' => round($average, 2),
            'diff_percent' => $diffPercent,
            'count' => $count,
            'average_text' => number_format(round($average, 2), 2, '.', ''),
            'diff_text' => $this->formatDiffPercent($diffPercent),
            'box_classes' => $this->fairPriceBoxClasses($status),
        ];
    }

    public static function statusFromDiff(float $diff): string
    {
        if ($diff < -10) {
            return 'lēta';
        }

        if ($diff > 10) {
            return 'dārga';
        }

        return 'taisnīga';
    }

    private function priceDiffPercent(float $average): int
    {
        $difference = ((float) $this->price) - $average;

        return (int) round(($difference / $average) * 100);
    }

    private function formatDiffPercent(int $diffPercent): string
    {
        if ($diffPercent > 0) {
            return '+' . $diffPercent . '%';
        }

        return $diffPercent . '%';
    }

    private function fairPriceBoxClasses(string $status): string
    {
        if ($status === 'lēta') {
            return 'border-green-200 bg-green-50 text-green-800';
        }

        if ($status === 'dārga') {
            return 'border-red-200 bg-red-50 text-red-800';
        }

        return 'border-gray-200 bg-gray-50 text-gray-700';
    }

    public function registerView(?int $viewerId): void
    {
        if ($viewerId === $this->user_id) {
            return;
        }

        $this->increment('views_count');
    }

    public function savesCount(): int
    {
        return $this->savedByUsers()->count();
    }

    public function isSavedBy(?User $user): bool
    {
        return $user !== null
            && $this->savedByUsers()->whereKey($user->id)->exists();
    }

    public function addImages(array $files): void
    {
        foreach ($files as $image) {
            $this->images()->create([
                'image_path' => $image->store('listings', 'public'),
            ]);
        }
    }

    public function notifyMatchingAlerts(): void
    {
        try {
            $alerts = CarAlert::with('user')->get()
                ->filter(fn (CarAlert $alert) => $alert->matches($this))
                ->reject(fn (CarAlert $alert) => $alert->user_id === $this->user_id)
                ->unique('user_id');

            foreach ($alerts as $alert) {
                $alert->user->notify(new NewListingMatchesAlert($this));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class);
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_listings');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
