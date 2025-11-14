<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TasbihDua extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(TasbihCategory::class, 'tasbih_category_id');
    }
}
