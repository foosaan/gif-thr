<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = ['ip_address', 'visited_date'];

    public static function track(): void
    {
        self::firstOrCreate([
            'ip_address' => request()->ip(),
            'visited_date' => now()->toDateString(),
        ]);
    }

    public static function totalCount(): int
    {
        return self::count();
    }

    public static function uniqueCount(): int
    {
        return self::distinct('ip_address')->count('ip_address');
    }
}
