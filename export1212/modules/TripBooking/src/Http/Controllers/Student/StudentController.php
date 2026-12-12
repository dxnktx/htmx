<?php

namespace Modules\TripBooking\src\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\TripBooking\src\Models\Student;
use Modules\TripBooking\src\Repositories\Student\StudentRepositoryInterface;
use Modules\TripBooking\src\Support\DeleteAccessGuard;

class StudentController extends Controller
{
    private $studentRepository;
    private $deleteAccessGuard;

    public function __construct(StudentRepositoryInterface $studentRepository, DeleteAccessGuard $deleteAccessGuard)
    {
        $this->studentRepository = $studentRepository;
        $this->deleteAccessGuard = $deleteAccessGuard;
    }

    public function index()
    {
        $datas = $this->studentRepository->all();
        return view('TripBooking::student.index', compact('datas'));
    }

    public function destroy($id)
    {
        abort_if($this->deleteAccessGuard->isRoleAtLeast3(), 403);

        $this->studentRepository->delete($id);
        return redirect()->route('student_index')->with('success', __('Data is deleted successfully.'));
    }
    
    public function export(Request $request)
    {
        return $this->studentRepository->export($request);
    }

}
