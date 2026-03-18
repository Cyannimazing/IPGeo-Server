<?php

namespace App\Http\Requests\Geo;

use Illuminate\Foundation\Http\FormRequest;

class DeleteHistoriesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'history_ids' => ['required', 'array', 'min:1'],
            'history_ids.*' => ['required', 'integer', 'distinct'],
        ];
    }
}
