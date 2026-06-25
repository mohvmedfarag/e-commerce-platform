<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Coupon extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'discount_percentage',
        'start_date',
        'end_date',
        'limit',
        'time_used',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'discount_percentage' => 'integer',
        'limit' => 'integer',
        'time_used' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'status_text',
        'is_available',
        'discount_formatted',
        'remaining_uses'
    ];

    /**
     * Get the coupon code in uppercase.
     */
    public function getCodeAttribute($value): string
    {
        return strtoupper($value);
    }

    /**
     * Set the coupon code to uppercase.
     */
    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] = strtoupper($value);
    }

    /**
     * Check if the coupon is valid.
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->isExpired()) {
            return false;
        }

        if (!$this->hasAvailability()) {
            return false;
        }

        return true;
    }

    /**
     * Check if the coupon is expired.
     */
    public function isExpired(): bool
    {
        $now = Carbon::now();

        if ($this->end_date && $now->greaterThan($this->end_date)) {
            return true;
        }

        return false;
    }

    /**
     * Check if the coupon has started.
     */
    public function hasStarted(): bool
    {
        $now = Carbon::now();

        if ($this->start_date && $now->lessThan($this->start_date)) {
            return false;
        }

        return true;
    }

    /**
     * Check if the coupon has availability.
     */
    public function hasAvailability(): bool
    {
        if ($this->limit === null) {
            return true;
        }

        return $this->time_used < $this->limit;
    }

    /**
     * Get remaining uses.
     */
    public function getRemainingUsesAttribute(): ?int
    {
        if ($this->limit === null) {
            return null;
        }

        return max(0, $this->limit - $this->time_used);
    }

    /**
     * Get the discount value as a formatted percentage.
     */
    public function getDiscountFormattedAttribute(): string
    {
        return $this->discount_percentage . '%';
    }

    /**
     * Check if the coupon is available.
     */
    public function getIsAvailableAttribute(): bool
    {
        return $this->isValid();
    }

    public function getStatusTextAttribute()
    {
        return $this->is_active
            ? __('dashboard.active')
            : __('dashboard.inactive');
    }

    /**
     * Increment the time_used counter.
     */
    public function incrementUsage(): bool
    {
        if (!$this->hasAvailability()) {
            return false;
        }

        $this->increment('time_used');
        return true;
    }

    /**
     * Decrement the time_used counter.
     */
    public function decrementUsage(): void
    {
        $this->decrement('time_used');
    }

    /**
     * Scope a query to only include active coupons.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive coupons.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include valid coupons.
     */
    public function scopeValid(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query->where('is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->where(function ($query) {
                $query->whereNull('limit')
                    ->orWhereRaw('time_used < limit');
            });
    }

    /**
     * Scope a query to only include expired coupons.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('end_date', '<', Carbon::now());
    }

    /**
     * Scope a query to only include upcoming coupons.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>', Carbon::now());
    }

    /**
     * Scope a query to only include coupons that haven't started yet.
     */
    public function scopeNotStarted(Builder $query): Builder
    {
        return $query->where('start_date', '>', Carbon::now());
    }

    /**
     * Scope a query to only include coupons that have available uses.
     */
    public function scopeHasAvailability(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->whereNull('limit')
                ->orWhereRaw('time_used < limit');
        });
    }

    /**
     * Scope a query to only include coupons that are fully used.
     */
    public function scopeFullyUsed(Builder $query): Builder
    {
        return $query->whereNotNull('limit')
            ->whereRaw('time_used >= limit');
    }

    /**
     * Scope a query to search by coupon code.
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where('code', 'LIKE', '%' . strtoupper($search) . '%');
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateBetween(Builder $query, string $start, string $end): Builder
    {
        return $query->whereBetween('start_date', [$start, $end])
            ->orWhereBetween('end_date', [$start, $end]);
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        // Auto-capitalize code when creating/updating
        static::saving(function ($coupon) {
            $coupon->code = strtoupper($coupon->code);
        });
    }
}
