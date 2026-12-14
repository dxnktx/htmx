@extends('TripBooking::layout.guest')

@section('heading', __('Chưa đến giờ mở đăng ký'))

@section('main_content')
    <div class="container mt-5">
        <div class="alert alert-warning text-center">
            <h4>{{ __('Chưa đến giờ mở đăng ký') }}</h4>
            <p class="mb-0">
                {{ __('Form đăng ký sẽ bắt đầu mở lúc') }}
                <strong>{{ $opensAtLabel }}</strong>
                {{ __('(giờ Việt Nam).') }}
            </p>
        </div>
    </div>
@endsection
