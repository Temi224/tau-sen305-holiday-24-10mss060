<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostFilterRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'category' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:100'],
        ];

        if ($this->routeIs('api.v1.posts.index')) {
            $rules['per_page'] = ['sometimes', 'integer', 'min:1', 'max:50'];
        }

        return $rules;
    }
}
