<?php

namespace Modules\TripBooking\src\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use Modules\TripBooking\src\Models\Trip;
use Modules\TripBooking\src\Repositories\Trip\TripRepositoryInterface;
use Modules\TripBooking\src\Support\DeleteAccessGuard;
use Modules\TripBooking\src\Support\TripAccessScope;

class TripController extends Controller
{
    private $tripRepository;
    private $tripAccessScope;
    private $deleteAccessGuard;

    public function __construct(TripRepositoryInterface $tripRepository, TripAccessScope $tripAccessScope, DeleteAccessGuard $deleteAccessGuard)
    {
        $this->tripRepository = $tripRepository;
        $this->tripAccessScope = $tripAccessScope;
        $this->deleteAccessGuard = $deleteAccessGuard;
    }

    public function index()
    {
        $query = Trip::with('rUser', 'rStudent');
        $query = $this->tripAccessScope->scopeForRole4($query);
        $datas = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('TripBooking::trip.index', compact('datas'));
    }

    public function destroy($id)
    {
        abort_if($this->deleteAccessGuard->isRoleAtLeast3(), 403);

        if ($this->tripAccessScope->isRole4()) {
            $trip = $this->tripAccessScope->findTripForRole4ById($id);
            $trip->delete();
        } else {
            $this->tripRepository->delete($id);
        }

        return redirect()->route('trip_index')->with('success', __('Data is deleted successfully.'));
    }
    
    public function export() 
    {
        return $this->tripRepository->export();
    }

}
