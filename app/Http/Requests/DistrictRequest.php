<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('patch');
        $requiredRule = $isPatch ? 'sometimes|required' : 'required';
        $districtId = $this->route('district')?->id ?? $this->route('district');

        $codeUniqueRule = Rule::unique('districts', 'code');
        if ($districtId) {
            $codeUniqueRule = $codeUniqueRule->ignore($districtId);
        }

        return [
            'city_id' => [
                $requiredRule,
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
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