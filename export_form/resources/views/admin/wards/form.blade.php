@extends('TripBooking::layout.app')

@section('heading', $ward->exists ? 'Cập nhật Xã/Phường' : 'Thêm Xã/Phường')

@section('button')
    <a href="{{ route('admin.wards.index') }}" class="btn btn-secondary btn-sm ms-2">Danh sách</a>
@endsection

@section('main_content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ $ward->exists ? route('admin.wards.update', $ward) : route('admin.wards.store') }}">
                        @csrf
                        @if ($ward->exists)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="station_id" class="form-label">Tỉnh/thành phố</label>
                            <select id="station_id" name="station_id" class="form-select @error('station_id') is-invalid @enderror" required>
                                <option value="">-- Chọn tỉnh/thành phố --</option>
                                @foreach ($stations as $station)
                                    <option value="{{ $station->id }}" @selected(old('station_id', $ward->station_id) == $station->id)>
                                        {{ $station->tinh_thanh }}
                                    </option>
                                @endforeach
                            </select>
                            @error('station_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Tên xã/phường</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $ward->name) }}"
                                class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
