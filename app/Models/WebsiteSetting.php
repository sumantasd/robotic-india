<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'label',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $record = static::where('key', $key)->first();

        return $record?->value ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::where('key', $key)->update(['value' => $value]);
    }
}
