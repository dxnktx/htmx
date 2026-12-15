<?php

namespace Modules\TripBooking\src\Http\Requests\Student;

use Modules\TripBooking\src\Http\Requests\BaseFormRequest;

class SearchStudentRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'loai_luu_tru' => ['nullable', 'in:ngoai_tru,noi_tru'],
            'loai_dhqg' => ['nullable', 'in:dhqg,ngoai_dhqg'],
        ]);
    }

    public function messages()
    {
        return array_merge(parent::messages(), []);
    }

    public function filters()
    {
        return array_merge(parent::messages(), []);
    }
}
