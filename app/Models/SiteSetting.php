<?php

namespace App\Models;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_description',
        'support_email',
        'business_phone',
        'business_address',
        'primary_color',
        'logo_path',
        'favicon_path',
        'opening_hours',
        'holiday_closures',
        'timezone',
        'currency',
        'date_format',
        'time_format',
        'social_links',
        'contact_form_notifications_enabled',
        'contact_notification_email',
        'product_notifications_enabled',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Moka Coffee House',
            'site_description' => 'Thoughtfully roasted, carefully brewed, and always worth slowing down for.',
            'support_email' => 'husainqutab65@gmail.com',
            'business_phone' => '0321 785 1666',
            'business_address' => null,
            'primary_color' => '#8B4513',
            'logo_path' => null,
            'favicon_path' => null,
            'opening_hours' => collect([
                'Monday',
                'Tuesday',
                'Wednesday',
                'Thursday',
                'Friday',
                'Saturday',
                'Sunday',
            ])->map(fn (string $day): array => [
                'day' => $day,
                'is_closed' => false,
                'opens_at' => '07:00',
                'closes_at' => '22:00',
            ])->all(),
            'holiday_closures' => [],
            'timezone' => config('app.timezone', 'UTC'),
            'currency' => 'USD',
            'date_format' => 'M j, Y',
            'time_format' => 'g:i A',
            'social_links' => [],
            'contact_form_notifications_enabled' => true,
            'contact_notification_email' => null,
            'product_notifications_enabled' => true,
        ];
    }

    public static function current(): self
    {
        return static::query()->find(1) ?? new static(static::defaults());
    }

    /**
     * @return array<string>
     */
    public function formattedOpeningHours(): array
    {
        return array_map(function (array $schedule): string {
            if ($schedule['is_closed']) {
                return "{$schedule['day']}: Closed";
            }

            $opensAt = new DateTimeImmutable($schedule['opens_at'], new DateTimeZone($this->timezone));
            $closesAt = new DateTimeImmutable($schedule['closes_at'], new DateTimeZone($this->timezone));

            return "{$schedule['day']}: {$opensAt->format($this->time_format)} – {$closesAt->format($this->time_format)}";
        }, $this->opening_hours ?? []);
    }

    /**
     * @return array<array{name: string, date: string}>
     */
    public function upcomingHolidayClosures(): array
    {
        return array_values(array_filter(
            $this->holiday_closures ?? [],
            fn (array $closure): bool => Carbon::parse($closure['date'], $this->timezone)
                ->greaterThanOrEqualTo(now($this->timezone)->startOfDay()),
        ));
    }

    protected function casts(): array
    {
        return [
            'opening_hours' => 'array',
            'holiday_closures' => 'array',
            'social_links' => 'array',
            'contact_form_notifications_enabled' => 'boolean',
            'product_notifications_enabled' => 'boolean',
        ];
    }
}
