@extends('TripBooking::layout.app')

@section('heading', 'Quản lý Xã/Phường')

@section('button')
    <a href="{{ route('admin.wards.create') }}" class="btn btn-primary btn-sm ms-2">
        <i class="bi bi-plus"></i> Thêm xã/phường
    </a>
@endsection

@section('main_content')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tên xã/phường</th>
                                    <th>Tỉnh/thành phố</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($wards as $ward)
                                    <tr>
                                        <td>{{ $wards->firstItem() + $loop->index }}</td>
                                        <td>{{ $ward->name }}</td>
                                        <td>{{ $ward->station->tinh_thanh }}</td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('admin.wards.show', $ward) }}" class="btn btn-info btn-sm">Xem</a>
                                            <a href="{{ route('admin.wards.edit', $ward) }}" class="btn btn-primary btn-sm">Sửa</a>
                                            <form action="{{ route('admin.wards.destroy', $ward) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa xã/phường này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Chưa có xã/phường nào.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $wards->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
