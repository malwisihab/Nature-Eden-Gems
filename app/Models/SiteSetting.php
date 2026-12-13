<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    public static function contact(bool $onlyActiveSocials = true): array
    {
        $defaults = config('contact', []);

        try {
            $saved = Cache::rememberForever('site_setting.contact', function () {
                return static::where('key', 'contact')->value('value') ?? [];
            });
        } catch (Throwable $e) {
            $saved = [];
        }

        if (!is_array($saved)) {
            $saved = [];
        }

        $merged = array_replace($defaults, $saved);

        if ($onlyActiveSocials && !empty($merged['socials']) && is_array($merged['socials'])) {
            $merged['socials'] = array_values(array_filter(
                $merged['socials'],
                fn ($item) => !empty($item['handle']) && !empty($item['url'])
            ));
        }

        return $merged;
    }

    public static function putContact(array $data): void
    {
        static::updateOrCreate(
            ['key' => 'contact'],
            ['value' => $data]
        );

        Cache::forget('site_setting.contact');
    }
}