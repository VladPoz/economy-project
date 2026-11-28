<?php

namespace App\Http\Requests;

use App\Support\BalanceRatios;
use Illuminate\Foundation\Http\FormRequest;

class BalanceInputRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('report')) ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $rules = [];

        foreach (BalanceRatios::inputKeys() as $key) {
            $rules[$key] = ['nullable', 'numeric', 'min:0', 'max:999999999999999'];
        }

        return $rules;
    }
}
