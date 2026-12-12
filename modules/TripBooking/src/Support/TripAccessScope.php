<?php

namespace Modules\TripBooking\src\Support;

use Illuminate\Database\Eloquent\Builder;
use Modules\Authetication\src\Models\User;
use Modules\TripBooking\src\Models\Trip;

class TripAccessScope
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

        return $query->whereHas(
            'rStudent',
            fn (Builder $studentQuery) => $studentQuery->where('don_vi_dao_tao', $unit)
        );
    }

    public function findTripForRole4ById($id): Trip
    {
        $trip = Trip::with('rStudent')->find($id);

        abort_if($trip === null, 404);

        $this->authorizeTripForRole4($trip);

        return $trip;
    }

    public function findTripForRole4ByMssv($mssv): Trip
    {
        $trip = Trip::with('rStudent')
            ->where('ma_sinh_vien', $mssv)
            ->first();

        abort_if($trip === null, 404);

        $this->authorizeTripForRole4($trip);

        return $trip;
    }

    private function authorizeTripForRole4(Trip $trip): void
    {
        $user = auth()->user();
        $unit = $user instanceof User ? $user->ten_don_vi : null;
        $student = $trip->rStudent;

        abort_unless(
            !blank($unit)
                && $student !== null
                && !blank($student->don_vi_dao_tao)
                && $student->don_vi_dao_tao === $unit,
            403
        );
    }
}
