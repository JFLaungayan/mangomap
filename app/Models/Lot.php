<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Lot extends Model
{
    protected $table = 'lots';

    protected $fillable = [
        'lot_tag',
        'lot_name',
        'tree_count',
        'description',
        'status',
        'coordinates',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function viewpoints()
    {
        return $this->hasMany(LotViewpoint::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}
