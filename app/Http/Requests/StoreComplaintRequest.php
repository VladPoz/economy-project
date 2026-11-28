<?php

namespace App\Http\Requests;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', [Complaint::class, $this->route('report')]) ?? false;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', Rule::in(Complaint::REASONS)],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
