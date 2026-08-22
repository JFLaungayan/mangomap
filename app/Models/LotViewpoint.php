<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LotViewpoint extends Model
{
    protected $fillable = [
        'lot_id',
        'coordinates',
        'image',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }
}