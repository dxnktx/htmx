<div class='row mb-3 mt-3'>
    <label for='ten_tai_khoan'
        class='col-sm-2 col-form-label'>{{ __('Tên tài khoản') }}</label>
    <div class='col-sm-10'>
        <input type='text' id='ten_tai_khoan' name='ten_tai_khoan'
            class='form-control @error('ten_tai_khoan') is-invalid @enderror'
            value='{{ old('ten_tai_khoan', $user->ten_tai_khoan ?? $user->ho_va_ten) }}' />
        @error('ten_tai_khoan')
            <div class='invalid-feedback'>{{ $message }}</div>
        @enderror
    </div>
</div>

<div class='row mb-3'>
    <label for='so_tai_khoan'
        class='col-sm-2 col-form-label'>{{ __('Số tài khoản') }}</label>
    <div class='col-sm-10'>
        <input type='text' name='so_tai_khoan'
            class='form-control @error('so_tai_khoan') is-invalid @enderror'
            value='{{ old('so_tai_khoan', $user->so_tai_khoan) }}' />
        @error('so_tai_khoan')
            <div class='invalid-feedback'>{{ $message }}</div>
        @enderror
    </div>
</div>

<div class='row mb-3'>
    <label for='ten_ngan_hang'
        class='col-sm-2 col-form-label'>{{ __('Tên ngân hàng') }}</label>
    <div class='col-sm-10'>
        <select name="ten_ngan_hang"
            class='form-control @error('ten_ngan_hang') is-invalid @enderror'>
            @foreach ($banks as $bank)
                <option value="{{ $bank['ten_ngan_hang'] }}"
                    @if ($bank['ten_ngan_hang'] == old('ten_ngan_hang', $user->ngan_hang) || $bank['ten_ngan_hang'] == $user->ngan_hang) selected="selected" @endif>
                    {{ $bank['ten_ngan_hang'] }}</option>
            @endforeach
        </select>
        @error('ten_ngan_hang')
            <div class='invalid-feedback'>{{ $message }}</div>
        @enderror
    </div>
</div>

<div class='row mb-3'>
    <label for='chi_nhanh'
        class='col-sm-2 col-form-label'>{{ __('Chi nhánh') }}</label>
    <div class='col-sm-10'>
        <input type='text' name='chi_nhanh'
            class='form-control @error('chi_nhanh') is-invalid @enderror'
            value='{{ old('chi_nhanh', $user->chi_nhanh) }}'/>
        @error('chi_nhanh')
            <div class='invalid-feedback'>{{ $message }}</div>
        @enderror
    </div>
</div>

<div class='row mb-3'>
    <label class='col-sm-12 col-form-label'>
        {{ __('Bạn đã đăng ký hoặc nhận hỗ trợ về quê từ chương trình khác chưa? ') }}
    </label>
    <div class='col-sm-11'>
        @php
            $supportStatus = old('trang_thai_ho_tro_khac', $trip->trang_thai_ho_tro_khac);
        @endphp
        @foreach ([0 => 'Chưa', 1 => 'Đã đăng ký, đang chờ kết quả', 2 => 'Đã được hỗ trợ (ghi rõ nội dung)'] as $value => $label)
            <div class='form-check'>
                <input type='radio' name='trang_thai_ho_tro_khac'
                    id='trang_thai_ho_tro_khac_{{ $value }}'
                    class='form-check-input @error('trang_thai_ho_tro_khac') is-invalid @enderror'
                    value='{{ $value }}'
                    @checked((string) $supportStatus === (string) $value)
                    required>
                <label class='form-check-label' for='trang_thai_ho_tro_khac_{{ $value }}'>
                    {{ $label }}
                </label>
            </div>
        @endforeach
        @error('trang_thai_ho_tro_khac')
            <div class='invalid-feedback d-block'>{{ $message }}</div>
        @enderror

        <div id='noi_dung_ho_tro_khac_wrapper'
            @if ((string) $supportStatus !== '2') hidden @endif>
            <label for='noi_dung_ho_tro_khac' class='form-label mt-2'>
                {{ __('Nội dung hỗ trợ đã nhận') }}
            </label>
            <textarea name='noi_dung_ho_tro_khac' id='noi_dung_ho_tro_khac'
                class='form-control @error('noi_dung_ho_tro_khac') is-invalid @enderror'
                rows='3'
                @if ((string) $supportStatus !== '2') disabled @endif
                @if ((string) $supportStatus === '2') required @endif>{{ old('noi_dung_ho_tro_khac', $trip->noi_dung_ho_tro_khac) }}</textarea>
            @error('noi_dung_ho_tro_khac')
                <div class='invalid-feedback'>{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class='row mb-3'>
    <div class='col-sm-12' style="margin-top: 20px;">
        <input class="form-check-input" type="checkbox" value="1" name="dong_y_cam_ket"
            id="dong_y_cam_ket"
            class='form-control @error('dong_y_cam_ket') is-invalid @enderror'
            value='{{ old('dong_y_cam_ket', $item->dong_y_cam_ket) }}' required>
        <span class="form-check-label" for="dong_y_cam_ket" style="font-weight: 600; font-style:italic">
            {{ __('Tôi cam kết các thông tin kê khai là trung thực; không nhận trùng các khoản hỗ trợ có cùng nội dung. Trường hợp được nhận hỗ trợ từ nguồn khác hoặc không tiếp tục tham gia chương trình, tôi sẽ chủ động thông báo kịp thời cho Ban Tổ chức. Tôi đồng ý cung cấp thông tin và hiểu rằng phương án hỗ trợ do Ban Tổ chức xem xét, quyết định.') }}
</span>
        @error('dong_y_cam_ket')
            <div class='invalid-feedback'>{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const supportStatusInputs = document.querySelectorAll(
                'input[name="trang_thai_ho_tro_khac"]'
            );
            const detailWrapper = document.getElementById('noi_dung_ho_tro_khac_wrapper');
            const detailInput = document.getElementById('noi_dung_ho_tro_khac');

            function toggleSupportDetail() {
                const selected = document.querySelector(
                    'input[name="trang_thai_ho_tro_khac"]:checked'
                );
                const shouldShow = selected && selected.value === '2';

                detailWrapper.hidden = !shouldShow;
                detailInput.disabled = !shouldShow;
                detailInput.required = shouldShow;

                if (!shouldShow) {
                    detailInput.value = '';
                }
            }

            supportStatusInputs.forEach(function(input) {
                input.addEventListener('change', toggleSupportDetail);
            });

            toggleSupportDetail();
        });
    </script>
@endpush
