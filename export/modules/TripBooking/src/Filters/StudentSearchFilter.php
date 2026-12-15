<?php

namespace Modules\TripBooking\src\Filters;

class StudentSearchFilter extends StudentFilter
{
    public function filterLoaiLuuTru($value)
    {
        if ($value === 'ngoai_tru') {
            return $this->builder->whereHas('rUser', function ($query) {
                $query->whereRaw('LENGTH(uid) >= 36');
            });
        }

        if ($value === 'noi_tru') {
            return $this->builder->where(function ($query) {
                $query->whereDoesntHave('rUser')
                    ->orWhereHas('rUser', function ($userQuery) {
                        $userQuery->whereRaw('COALESCE(LENGTH(uid), 0) < 36');
                    });
            });
        }

        return $this->builder;
    }

    public function filterLoaiDhqg($value)
    {
        if ($value === 'dhqg') {
            return $this->builder->where(function ($query) {
                $query->where('don_vi_dao_tao', 'like', '%ĐHQG-HCM%')
                    ->orWhere('don_vi_dao_tao', 'like', '%Phổ Thông Năng Khiếu%');
            });
        }

        if ($value === 'ngoai_dhqg') {
            return $this->builder->where(function ($query) {
                $query->whereNull('don_vi_dao_tao')
                    ->orWhere(function ($query) {
                        $query->where('don_vi_dao_tao', 'not like', '%ĐHQG-HCM%')
                            ->where('don_vi_dao_tao', 'not like', '%Phổ Thông Năng Khiếu%');
                    });
            });
        }

        return $this->builder;
    }
}
