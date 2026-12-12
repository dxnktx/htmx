<?php

namespace Modules\TripBooking\src\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromView;

class StudentExport implements FromView
{
    private $query;

    public function __construct(Builder $query = null)
    {
        $this->query = $query;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $students = $this->query
            ? $this->query->get()
            : \Modules\TripBooking\src\Models\Student::with('rUser', 'rTrip.ward')->orderBy('created_at')->get();
        
        return view('TripBooking::student.export', [
            'students' => $students,
        ]);
    }

}
