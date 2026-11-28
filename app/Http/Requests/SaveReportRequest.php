<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('report')) ?? false;
    }

    public function rules(): array
    {
        return [
            'columns' => ['required', 'array', 'min:1', 'max:24'],
            'columns.*.label' => ['nullable', 'string', 'max:120'],
            'rows' => ['required', 'array', 'min:1', 'max:100'],
            'rows.*.label' => ['nullable', 'string', 'max:120'],
            'rows.*.row_type' => ['required', 'in:header,data,total,spacer'],
            'rows.*.indent' => ['nullable', 'integer', 'min:0', 'max:3'],
            'rows.*.is_bold' => ['nullable', 'boolean'],
            'rows.*.value_format' => ['required', 'in:number,currency,percent'],
            'rows.*.cells' => ['nullable', 'array'],
            'rows.*.cells.*' => ['nullable', 'string', 'max:1000'],
            'settings' => ['nullable', 'array'],
            'settings.show_chart' => ['nullable', 'boolean'],
            'settings.decimals' => ['nullable', 'integer', 'min:0', 'max:4'],
            'settings.company' => ['nullable', 'string', 'max:120'],
        ];
    }
}
