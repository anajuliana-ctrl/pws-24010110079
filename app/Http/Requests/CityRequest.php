<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('patch');
        $requiredRule = $isPatch ? 'sometimes|required' : 'required';
        $cityId = $this->route('city')?->id ?? $this->route('city');

        $codeUniqueRule = Rule::unique('cities', 'code');
        if ($cityId) {
            $codeUniqueRule = $codeUniqueRule->ignore($cityId);
        }

        return [
            'province_id' => [
                $requiredRule,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $requiredRule,
                'string',
                'max:10',
                $codeUniqueRule,
            ],
            'name' => [
                $requiredRule,
                'string',
                'max:100',
            ],
        ];
    }
}