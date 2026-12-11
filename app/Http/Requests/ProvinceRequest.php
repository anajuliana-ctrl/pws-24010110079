<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProvinceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('patch');
        $requiredRule = $isPatch ? 'sometimes|required' : 'required';
        $provinceId = $this->route('province')?->id ?? $this->route('province');

        $codeUniqueRule = Rule::unique('provinces', 'code');
        if ($provinceId) {
            $codeUniqueRule = $codeUniqueRule->ignore($provinceId);
        }

        return [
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