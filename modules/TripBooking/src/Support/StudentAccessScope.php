<?php

namespace Modules\TripBooking\src\Support;

use Illuminate\Database\Eloquent\Builder;
use Modules\Authetication\src\Models\User;

class StudentAccessScope
{
    public function isRole4(): bool
    {
        $user = auth()->user();

        return $user instanceof User
            && $user->roles()->whereKey(4)->exists();
    }

    public function scopeForRole4(Builder $query): Builder
    {
        if (!$this->isRole4()) {
            return $query;
        }

        $unit = auth()->user()->ten_don_vi;

        if (blank($unit)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('don_vi_dao_tao', $unit);
    }
}
