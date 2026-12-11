@extends('TripBooking::layout.app')

@section('heading', 'Thông tin Xã/Phường')

@section('button')
    <a href="{{ route('admin.wards.index') }}" class="btn btn-secondary btn-sm ms-2">Danh sách</a>
    <a href="{{ route('admin.wards.edit', $ward) }}" class="btn btn-primary btn-sm ms-2">Sửa</a>
@endsection

@section('main_content')
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Tên xã/phường</dt>
                <dd class="col-sm-9">{{ $ward->name }}</dd>
                <dt class="col-sm-3">Tỉnh/thành phố</dt>
                <dd class="col-sm-9">{{ $ward->station->tinh_thanh }}</dd>
            </dl>
        </div>
    </div>
@endsection
