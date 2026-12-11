<?php

namespace Modules\TripBooking\src\Models;

use App\Models\Ward;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'tinh_thanh',
    ];

    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class);
    }
}
