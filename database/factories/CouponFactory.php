<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code' => $this->generateUniqueCode(),
            'discount_percentage' => $this->faker->numberBetween(5, 50),
            'start_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'end_date' => $this->faker->dateTimeBetween('+1 month', '+6 months'),
            'limit' => $this->faker->optional(0.7, null)->numberBetween(10, 100),
            'time_used' => $this->faker->numberBetween(0, 20),
            'is_active' => $this->faker->boolean(80), // 80% chance of being active
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Generate a unique coupon code.
     */
    private function generateUniqueCode(): string
    {
        $prefixes = ['SAVE', 'DISCOUNT', 'WELCOME', 'FLASH', 'SUMMER', 'WINTER',
                     'SPRING', 'FALL', 'HOLIDAY', 'SPECIAL', 'VIP', 'GOLD'];

        $prefix = $this->faker->randomElement($prefixes);
        $suffix = $this->faker->bothify('??##?'); // Random letters and numbers

        $code = $prefix . $suffix;

        // Ensure uniqueness (optional - database will enforce anyway)
        while (Coupon::where('code', $code)->exists()) {
            $suffix = $this->faker->bothify('??##?');
            $code = $prefix . $suffix;
        }

        return $code;
    }

    /**
     * State: Coupon is active.
     */
    public function active(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => true,
            ];
        });
    }

    /**
     * State: Coupon is inactive.
     */
    public function inactive(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }

    /**
     * State: Coupon is expired.
     */
    public function expired(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'end_date' => $this->faker->dateTimeBetween('-6 months', '-1 day'),
                'is_active' => true,
            ];
        });
    }

    /**
     * State: Coupon hasn't started yet.
     */
    public function upcoming(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'start_date' => $this->faker->dateTimeBetween('+1 day', '+1 month'),
                'end_date' => $this->faker->dateTimeBetween('+2 months', '+6 months'),
                'is_active' => true,
            ];
        });
    }

    /**
     * State: Coupon has unlimited usage.
     */
    public function unlimited(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'limit' => null,
            ];
        });
    }

    /**
     * State: Coupon has limited usage.
     */
    public function limited(int $limit = 50): static
    {
        return $this->state(function (array $attributes) use ($limit) {
            return [
                'limit' => $limit,
                'time_used' => $this->faker->numberBetween(0, $limit - 1),
            ];
        });
    }

    /**
     * State: Coupon is fully used.
     */
    public function fullyUsed(): static
    {
        return $this->state(function (array $attributes) {
            $limit = $this->faker->numberBetween(10, 100);
            return [
                'limit' => $limit,
                'time_used' => $limit,
                'is_active' => true,
            ];
        });
    }

    /**
     * State: Coupon has a specific discount percentage.
     */
    public function discount(int $percentage): static
    {
        return $this->state(function (array $attributes) use ($percentage) {
            return [
                'discount_percentage' => $percentage,
            ];
        });
    }

    /**
     * State: Coupon for a specific date range.
     */
    public function dateRange(string $start, string $end): static
    {
        return $this->state(function (array $attributes) use ($start, $end) {
            return [
                'start_date' => $start,
                'end_date' => $end,
            ];
        });
    }
}
