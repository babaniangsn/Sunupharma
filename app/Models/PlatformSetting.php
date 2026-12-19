<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function valueFor(string $key, mixed $default = null): mixed
    {
        return cache()->remember('platform_settings.' . $key, now()->addMinutes(10), function () use ($key, $default) {
            return static::query()->where('key', $key)->value('value') ?? $default;
        });
    }
}
