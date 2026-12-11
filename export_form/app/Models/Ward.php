<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\TripBooking\src\Models\Station;

class Ward extends Model
{
    protected $fillable = [
        'station_id',
        'name',
    ];

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }
}
