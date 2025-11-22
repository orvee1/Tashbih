<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TasbihStat extends Model
{
    protected $fillable = ['total_visits'];

    public static function incrementVisits(): void
    {
        $stat = static::firstOrCreate(
            ['id' => 1],
            ['total_visits' => 0]
        );

        $stat->increment('total_visits');
    }

    public static function totalVisits(): int
    {
        return (int) optional(static::first())->total_visits ?? 0;
    }
}
