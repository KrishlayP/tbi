<?php

namespace App\Http\Requests\Incubation;

use App\Models\Incubation;
use Illuminate\Foundation\Http\FormRequest;

class UploadBalanceSheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        $startup = Incubation::query()->find($this->integer('startup_id'));

        return $startup !== null && $this->user()?->can('viewDashboard', $startup) === true;
    }

    public function rules(): array
    {
        return [
            'startup_id' => ['required', 'integer', 'exists:incubation_form,id'],
            'ref_no' => ['required', 'string', 'max:100'],
            'fy' => ['required', 'string', 'max:30'],
            'upload_balancesheet' => ['required', 'file', 'mimes:pdf', 'max:1024'],
        ];
    }
}
