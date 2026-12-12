<?php

namespace Modules\TripBooking\src\Support;

use Modules\Authetication\src\Models\UserRole;

class DeleteAccessGuard
{
    public function isRoleAtLeast3(): bool
    {
        $user = auth()->user();

        if ($user === null) {
            return false;
        }

        return UserRole::where('user_id', $user->id)
            ->where('role_id', '>=', 3)
            ->exists();
    }
}
