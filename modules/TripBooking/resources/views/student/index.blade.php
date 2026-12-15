@extends('TripBooking::layout.app')

@section('heading', __('Students'))

@section('button')
<a href="{{ route('student_export', request()->only(['keyword', 'don_vi_dao_tao', 'sinh_vien_nam_thu'])) }}" class="btn btn-primary btn-sm ms-2"><i class="bi bi-cloud-download"></i> {{ __('Export') }}</a>
@endsection

@section('main_content')
<div class="row mb-3">
    <div class="alert alert-primary d-flex align-items-center" role="alert">
        <div>
            <h5>{{ __('Students') }}</h5>
            <span>{{ __('Below is a list of all students. You can add and edit students, change their status and see all infomation for each student.') }}</span>
        </div>
    </div>
</div>
<div class="row my-2 justify-content-end">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="search-container position-relative">
            <form action="{{ route('student_search') }}" method="get" name="student_search" class="d-flex align-items-center">
                <input name="keyword" class="form-control search-input ps-5 @error('keyword') is-invalid @enderror" value="{{ old('keyword') }}" type="search"
                    placeholder="{{ __('Search anything...') }}" aria-label="Search">
                @error('keyword') <div class='invalid-feedback'>{{ $message }}</div> @enderror
                <select name="loai_luu_tru" class="form-control ms-2" aria-label="{{ __('Loại lưu trú') }}">
                    <option value="">{{ __('Tất cả') }}</option>
                    <option value="ngoai_tru" @selected(request('loai_luu_tru') === 'ngoai_tru')>{{ __('Ngoại trú') }}</option>
                    <option value="noi_tru" @selected(request('loai_luu_tru') === 'noi_tru')>{{ __('Nội trú') }}</option>
                </select>
                <select name="loai_dhqg" class="form-control ms-2" aria-label="{{ __('Loại sinh viên') }}">
                    <option value="">{{ __('Tất cả') }}</option>
                    <option value="dhqg" @selected(request('loai_dhqg') === 'dhqg')>{{ __('Sinh viên ĐHQG') }}</option>
                    <option value="ngoai_dhqg" @selected(request('loai_dhqg') === 'ngoai_dhqg')>{{ __('Sinh viên ngoài ĐHQG') }}</option>
                </select>
                <button class="btn btn-search btn-outline-primary ms-2" type="submit">{{ __('Search') }}</button>
            </form>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>{{ __('Mã sinh viên') }}</th>
                                <th>{{ __('Tên sinh viên') }}</th>
                                <th>{{ __('Đơn vị đào tạo') }}</th>
                                <th>{{ __('Khoa/Bộ môn') }}</th>
                                <th>{{ __('Năm học') }}</th>
                                <th>{{ __('Điểm TB') }}</th>
                                <th>{{ __('Tình trạng') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datas as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration + (($_GET['page'] ?? 1) - 1) * 10 }}
                                </td>
                                <td>{{ $item->ma_sinh_vien }}</td>
                                <td>{{ $item->ten_sinh_vien }}</td>
                                <td>{{ $item->don_vi_dao_tao }}</td>
                                <td>{{ $item->khoa_bo_mon }}</td>
                                <td>{{ $item->sinh_vien_nam_thu }}</td>
                                <td>{{ $item->diem_trung_binh }}</td>
                                <td>@if($item->rTrip->status == 0) <span class="badge text-bg-primary">Đang xét duyệt</span> @elseif($item->rTrip->status == 1) <span class="badge text-bg-success">Đã xét duyệt</span> @else <span class="badge text-bg-danger">Đã từ chối</span> @endif</td>
                                <td class="py-1">
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <a href="{{ route('trip_detail', $item->ma_sinh_vien) }}" class="btn btn-primary btn-sm">{{ __('View') }}</a>
                                        <a href="{{ route('trip_approve', $item->rTrip->id) }}" class="btn btn-success btn-sm">{{ __('Approve') }}</a>
                                        <a href="{{ route('trip_reject', $item->rTrip->id) }}" class="btn btn-warning btn-sm">{{ __('Reject') }}</a>
                                        <a href="{{ route('student_delete', $item->id) }}" class="btn btn-danger btn-sm" onClick="return confirm('{{ __('Are you sure?') }}');">{{ __('Delete') }}</a>
                                        <!--
                                        <a href="{{ route('student_edit', $item->id) }}" class="btn btn-primary btn-sm">{{ __('Edit') }}</a>
                                        -->
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="jk-paginator mb-3">
                        {!! $datas->appends($_GET)->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection