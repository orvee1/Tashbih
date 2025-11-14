<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TasbihCategory extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function duas()
    {
        return $this->hasMany(TasbihDua::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
