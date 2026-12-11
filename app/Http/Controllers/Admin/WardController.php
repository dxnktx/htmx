<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ward;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\TripBooking\src\Models\Station;

class WardController extends Controller
{
    public function index(): View
    {
        $wards = Ward::query()
            ->with('station')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.wards.index', compact('wards'));
    }

    public function create(): View
    {
        return view('admin.wards.form', [
            'ward' => new Ward,
            'stations' => $this->stations(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Ward::create($this->validatedData($request));

        return redirect()
            ->route('admin.wards.index')
            ->with('success', 'Đã thêm xã/phường.');
    }

    public function show(Ward $ward): View
    {
        $ward->load('station');

        return view('admin.wards.show', compact('ward'));
    }

    public function edit(Ward $ward): View
    {
        return view('admin.wards.form', [
            'ward' => $ward,
            'stations' => $this->stations(),
        ]);
    }

    public function update(Request $request, Ward $ward): RedirectResponse
    {
        $ward->update($this->validatedData($request));

        return redirect()
            ->route('admin.wards.index')
            ->with('success', 'Đã cập nhật xã/phường.');
    }

    public function destroy(Ward $ward): RedirectResponse
    {
        $ward->delete();

        return redirect()
            ->route('admin.wards.index')
            ->with('success', 'Đã xóa xã/phường.');
    }

    private function stations(): Collection
    {
        return Station::query()
            ->orderBy('tinh_thanh')
            ->get(['id', 'tinh_thanh']);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'station_id' => ['required', 'integer', 'exists:stations,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);
    }
}
