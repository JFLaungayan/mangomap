<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    protected $table = 'lots';

    protected $fillable = [
        'lot_tag',
        'lot_name',
        'description',
        'coordinates',
        'status',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function viewpoints()
    {
        return $this->hasMany(LotViewpoint::class);
    }
}
