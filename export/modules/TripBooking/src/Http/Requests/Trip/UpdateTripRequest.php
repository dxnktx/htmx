<?php

namespace Modules\TripBooking\src\Http\Requests\Trip;

use Illuminate\Validation\Rule;
use Modules\TripBooking\src\Http\Requests\BaseFormRequest;

class UpdateTripRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        if (trim((string) $this->input('ward_id')) === '') {
            $this->merge([
                'ward_id' => null,
            ]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'ma_sinh_vien' => 'required',
            'don_vi_dao_tao' => 'required',
            'khoa_bo_mon' => 'required',
            'sinh_vien_nam_thu' => 'required',

            'thong_tin_nguoi_lien_he' => 'required',
            'so_dien_thoai_nguoi_than' => 'required',
            'tinh_thanh' => 'required',
            'station_id' => [
                'required',
                'integer',
                Rule::exists('stations', 'id')->where('tinh_thanh', $this->input('tinh_thanh')),
            ],
            'ward_id' => [
                'nullable',
                'integer',
                'required_if:has_ward_options,1',
                Rule::exists('wards', 'id')->where('station_id', $this->input('station_id')),
            ],
            'dia_diem_xuong_xe' => 'nullable',
            'dong_y_cam_ket' => 'required',
            'trang_thai_ho_tro_khac' => [
                'required',
                Rule::in([0, 1, 2]),
            ],
            'noi_dung_ho_tro_khac' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:trang_thai_ho_tro_khac,2',
            ],

            'ho_va_ten' => 'required',
            'gioi_tinh' => 'required',
            'so_cccd' => 'required',
            'ngay_sinh' => 'required',
            'cccd_mat_truoc' => 'required|mimes:jpeg,png',
            'cccd_mat_sau' => 'required|mimes:jpeg,png',
            'so_dien_thoai' => 'required',
            'email' => 'required|email',
            'dia_chi' => 'required',
            'noi_o_hien_tai' => 'required',
        ]);
    }

   public function messages()
   {
        return array_merge(parent::messages(), [
            'ma_sinh_vien.required' => 'Mã sinh viên không được để trống.',
            'don_vi_dao_tao.required' => 'Đơn vị đào tạo không được để trống.',
            'khoa_bo_mon.required' => 'Khoa/bộ môn không được để trống.',
            'sinh_vien_nam_thu.required' => 'Sinh viên năm thứ mấy không được để trống.',
            'thong_tin_nguoi_lien_he.required' => 'Thông tin người liên hệ không được để trống.',
            'so_dien_thoai_nguoi_than.required' => 'Số điện thoại người thân không được để trống.',
            'tinh_thanh.required' => 'Tỉnh thành đi đến không được để trống.',
            'station_id.required' => 'Vui lòng chọn tỉnh/thành phố hợp lệ.',
            'station_id.exists' => 'Tỉnh/thành phố đã chọn không hợp lệ.',
            'ward_id.required_if' => 'Vui lòng chọn địa điểm xuống xe.',
            'ward_id.exists' => 'Phường/xã không thuộc tỉnh/thành phố đã chọn.',
            'dia_diem_xuong_xe.required' => 'Địa điểm xuống xe không được để trống.',
            'ho_va_ten.required' => 'Họ và tên không được để trống.',
            'gioi_tinh.required' => 'Giới tính không được để trống.',
            'so_cccd.required' => 'Số CCCD không được để trống.',
            'ngay_sinh.required' => 'Ngày sinh không được để trống.',
            'cccd_mat_truoc.required' => 'Bạn chưa tải lên CCCD mặt trước.',
            'cccd_mat_sau.required' => 'Bạn chưa tải lên CCCD mặt sau.',
            'cccd_mat_truoc.mimes' => 'Định dang hình ảnh CCCD mặt trước không đúng, yêu cầu phải là hình JPG hoặc PNG.',
            'cccd_mat_sau.mimes' => 'Định dang hình ảnh CCCD mặt trước không đúng, yêu cầu phải là hình JPG hoặc PNG.',
            'so_dien_thoai.required' => 'Số điện thoại không được để trống.',
            'email.required' => 'Địa chỉ email không được để trống.',
            'dia_chi.required' => 'Địa chỉ không được để trống.',
            'noi_o_hien_tai.required' => 'Nơi ở hiện tại không được để trống.',
            'dong_y_cam_ket.required' => 'Bạn chưa đồng ý cam kết nên không thể đăng ký.',
            'trang_thai_ho_tro_khac.required' => 'Vui lòng chọn đáp án về việc đăng ký hoặc nhận hỗ trợ về quê từ chương trình khác.',
            'trang_thai_ho_tro_khac.in' => 'Đáp án về việc đăng ký hoặc nhận hỗ trợ về quê không hợp lệ.',
            'noi_dung_ho_tro_khac.required_if' => 'Vui lòng ghi rõ nội dung hỗ trợ đã nhận.',
            'noi_dung_ho_tro_khac.max' => 'Nội dung hỗ trợ đã nhận không được vượt quá 1000 ký tự.',
        ]);
   }

   public function filters()
   {
       return array_merge(parent::messages(), [
            
       ]);
   }
}
