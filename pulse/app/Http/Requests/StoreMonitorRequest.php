<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMonitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $userId = auth()->id();
        $ignoreId = $this->route('monitor')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('monitors', 'name')
                    ->where('user_id', $userId)
                    ->ignore($ignoreId),
            ],
            'url' => 'required|url|max:2048',
            'interval_seconds' => 'nullable|integer|min:30|max:86400',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'You already have a monitor with this name.',
        ];
    }
}
