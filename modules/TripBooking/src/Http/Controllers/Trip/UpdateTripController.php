<?php

namespace Modules\TripBooking\src\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Models\Ward;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Mail;
use Modules\TripBooking\src\Mail\Websitemail;
use Modules\TripBooking\src\Http\Requests\Trip\UpdateTripRequest;
use Modules\TripBooking\src\Repositories\Trip\TripRepositoryInterface;
use Modules\TripBooking\src\Repositories\Route\RouteRepositoryInterface;
use Modules\TripBooking\src\Repositories\Station\StationRepositoryInterface;
use Modules\TripBooking\src\Repositories\Unit\UnitRepositoryInterface;
use Modules\TripBooking\src\Repositories\Bank\BankRepositoryInterface;
use Modules\TripBooking\src\Models\Trip;
use Modules\Authetication\src\Models\User;
use Modules\TripBooking\src\Models\Route;
use Modules\TripBooking\src\Models\Station;
use Modules\TripBooking\src\Models\Student;
use Modules\TripBooking\src\Support\TripAccessScope;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UpdateTripController extends Controller
{
    private $tripRepository;
    private $routeRepository;
    private $stationRepository;
    private $unitRepository;
    private $bankRepository;
    private $tripAccessScope;

    public function __construct(TripRepositoryInterface $tripRepository, RouteRepositoryInterface $routeRepository, StationRepositoryInterface $stationRepository, UnitRepositoryInterface $unitRepository, BankRepositoryInterface $bankRepository, TripAccessScope $tripAccessScope)
    {
        $this->tripRepository = $tripRepository;
        $this->routeRepository = $routeRepository;
        $this->stationRepository = $stationRepository;
        $this->unitRepository = $unitRepository;
        $this->bankRepository = $bankRepository;
        $this->tripAccessScope = $tripAccessScope;
    }

    public function create($id = null)
    {
        $item = $this->tripRepository->find($id);
        $units = $this->unitRepository->get(99);
        $stations = $this->stationRepository->get(99);
        $banks = $this->bankRepository->get(99);

        // check lỗi id user
        $user = User::where('id', auth()->user()->id ?? '')->firstOrNew();
        $student = Student::where('ma_sinh_vien', auth()->user()->ma_sinh_vien ?? '')->firstOrNew();
        $trip = Trip::where('ma_sinh_vien', auth()->user()->ma_sinh_vien ?? '')->firstOrNew();
        $hideDiaDiemXuongXe = is_null($id);

        return view('TripBooking::trip.edit', compact('item', 'units', 'stations', 'banks', 'user', 'student', 'trip', 'hideDiaDiemXuongXe'));
    }

    public function detail($mssv)
    {
        if ($this->tripAccessScope->isRole4()) {
            $trip = $this->tripAccessScope->findTripForRole4ByMssv($mssv);
        } else {
            $trip = $this->tripRepository->findBy('ma_sinh_vien', $mssv);
        }

        $user = User::where('ma_sinh_vien', $trip->ma_sinh_vien)->first();
        $student = Student::where('ma_sinh_vien', $trip->ma_sinh_vien)->first();
        $ward = Ward::where('id', $trip->ward_id)->first();

        return view('TripBooking::trip.detail', compact('trip', 'user', 'student', 'ward'));
    }

    public function store(UpdateTripRequest $request)
    {
        try {
            $this->tripRepository->update($request);
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->back()
                ->withInput()
                ->with('error', __('Hệ thống đang bận, dữ liệu chưa được lưu. Vui lòng thử gửi lại sau ít phút.'));
        }

        $subject = __('Xác nhận tiếp nhận đơn đăng ký Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027');
        $message = __('Kính gửi sinh viên: ') . $request->ho_va_ten . ',<br>';
        $message .= __('Ban Tổ chức Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027 xác nhận đã tiếp nhận đơn đăng ký tham gia chương trình của bạn.<br>');
        $message .= __('Đơn đăng ký sẽ được Ban Tổ chức tổng hợp và xem xét theo các tiêu chí của chương trình. Kết quả xét duyệt sẽ được thông tin đến bạn qua email.<br>');
        $message .= __('Bạn vui lòng thường xuyên kiểm tra email và theo dõi các thông tin được Ban Tổ chức cập nhật để không bỏ lỡ những nội dung quan trọng của chương trình.<br>');

        $message .= __('Cảm ơn bạn đã quan tâm và đăng ký tham gia Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027. Chúc bạn có nhiều trải nghiệm ý nghĩa cùng chương trình. <br>');
        //$message .= __('Mã đăng ký của bạn là: <a href="https://htmx.ktxhcm.edu.vn/trip/detail/' . $request->ma_sinh_vien . '" title="' . $request->ma_sinh_vien . '">' . $request->ma_sinh_vien . '</a>. <br>');
        //$message .= __('Số điện thoại: ') . $request->so_dien_thoai . '<br>';
        //$message .= __('Điểm đến: ') . $request->tinh_thanh . '<br>';
        $message .= __('Trân trọng, <br>');
        $message .= __('Ban Tổ chức Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027.<br>');
        $message .= __('Email liên hệ: htmx@ktxhcm.edu.vn<br>');
        $message .= __('Website: htmx.ktxhcm.edu.vn <br>');

        // Chưa cung cấp mã tra cứu cho student
        Mail::to($request->email)->send(new Websitemail($subject, $message));

        return redirect()->route('trip_detail', $request->ma_sinh_vien)->with('success', __('Thank you for your application, we are reviewing it and will get back to you as soon as possible.'));
    }

    public function reset($id)
    {
        $trip_single = $this->findTripForAction($id);
        $trip_single->status = 0;
        $trip_single->update();

        return redirect()->back()->with('success', __('Data is updated successfully.'));
    }

    public function approve($id)
    {
        $trip_single = $this->findTripForAction($id);
        $trip_single->status = 1;
        $trip_single->update();

        $subject = __('Kết quả đăng ký Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027');
        $message = __('Chúc mừng đơn đăng ký tham gia Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027 của bạn đã được xét duyệt thành công!<br><br>');
        $message .= __('Dưới đây là một số thông tin chính liên quan đến Lễ Khởi hành Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027:<br>');
        $message .= __('<strong>1. Thời gian tổ chức chương trình:</strong> 06g00 ngày 28 tháng 01 năm 2027 (Nhằm ngày 25 tháng Chạp năm Đinh Mùi 2027).<br><br>');
        $message .= __('<strong>2. Địa điểm tổ chức chương trình: </strong>Quảng trường Cột mốc chủ quyền quần đảo Trường Sa – Ký túc xá Khu B ĐHQG-HCM, Khu phố Tân Hòa, Phường Đông Hòa, Thành phố Hồ Chí Minh.<br>');
        $message .= __('Sinh viên được xét duyệt thành công sẽ tham gia chuyến xe theo sự phân công của Ban Tổ chức tại Lễ Khởi hành, đồng thời được hỗ trợ vé lượt vào sau Tết theo kế hoạch của chương trình. Thông tin về hình thức hỗ trợ, thời gian và thủ tục nhận vé sẽ được Ban Tổ chức thông báo cụ thể đến sinh viên.<br>');
        $message .= __('Các thông tin về thời gian tập trung, phương tiện di chuyển, lịch trình, hỗ trợ vé lượt vào sau Tết và những lưu ý cần thiết sẽ được cập nhật tại:  <a href="https://zalo.me/g/cww1r8tzijlfucmfzjih">Nhóm Zalo</a>. Bạn vui lòng tham gia nhóm để theo dõi và tiếp nhận thông tin mới nhất từ chương trình.<br>');
        $message .= __('Ban Tổ chức đề nghị bạn thường xuyên theo dõi thông báo và phối hợp thực hiện theo đúng hướng dẫn nhằm bảo đảm chương trình diễn ra an toàn, thuận lợi.<br><br>');
        $message .= __('Chúc bạn có một Hành trình mùa xuân 2027 ấm áp, ý nghĩa và nhiều niềm vui.<br><br>');
        $message .= __('Trân trọng,<br>');
        $message .= __('Ban Tổ chức Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027.<br>');
        $message .= __('Email liên hệ: htmx@ktxhcm.edu.vn<br>');
        $message .= __('Website: htmx.ktxhcm.edu.vn <br>');

        Mail::to($trip_single->rUser->email)->send(new Websitemail($subject, $message));

        return redirect()->back()->with('success', __('Data is updated successfully.'));
    }

    public function reject($id)
    {
        $trip_single = $this->findTripForAction($id);
        $trip_single->status = 2;
        $trip_single->update();

        $subject = __('Kết quả đăng ký Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027');
        $message = __('Kính gửi sinh viên <strong>' . $trip_single->ten_sinh_vien . '</strong>,<br><br>');
        $message .= __('Ban Tổ chức Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027 chân thành cảm ơn bạn đã quan tâm và đăng ký tham gia chương trình.<br>');
        $message .= __('Sau khi tổng hợp và xem xét hồ sơ đăng ký, Ban Tổ chức rất tiếc chưa thể xét duyệt đăng ký của bạn trong đợt này do chưa đáp ứng các tiêu chí theo yêu cầu.<br><br>');
        $message .= __('Ban Tổ chức ghi nhận sự quan tâm và tinh thần tham gia của bạn, đồng thời mong tiếp tục nhận được sự đồng hành của bạn trong các chương trình sắp tới.<br><br>');
        $message .= __('Kính chúc bạn nhiều sức khỏe, học tập tốt và đón một mùa xuân tràn đầy niềm vui, hạnh phúc.<br><br>');
        $message .= __('Trân trọng,<br>');
        $message .= __('Ban Tổ chức Chương trình “Hành trình mùa xuân” – Xuân Đinh Mùi 2027.<br>');
        $message .= __('Email liên hệ: htmx@ktxhcm.edu.vn<br>');
        $message .= __('Website: htmx.ktxhcm.edu.vn <br>');

        Mail::to($trip_single->rUser->email)->send(new Websitemail($subject, $message));

        return redirect()->back()->with('success', __('Data is updated successfully.'));
    }

    private function findTripForAction($id)
    {
        if ($this->tripAccessScope->isRole4()) {
            return $this->tripAccessScope->findTripForRole4ById($id);
        }

        return $this->tripRepository->find($id);
    }
}
