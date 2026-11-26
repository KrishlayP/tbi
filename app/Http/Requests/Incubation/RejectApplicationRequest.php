<?php

namespace App\Http\Requests\Incubation;

use App\Models\IncubationProcess;
use Illuminate\Foundation\Http\FormRequest;

class RejectApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $process = IncubationProcess::query()->find($this->integer('application_id'));

        return $process !== null && $this->user()?->can('review', $process) === true;
    }

    public function rules(): array
    {
        return [
            'application_id' => ['required', 'integer', 'exists:incubation_process,id'],
            'ref_no' => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:200'],
        ];
    }
}
