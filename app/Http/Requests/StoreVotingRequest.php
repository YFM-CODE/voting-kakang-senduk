<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVotingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPemilih() ?? false;
    }

    public function rules(): array
    {
        return [
            'kontestan_id' => ['required', 'integer', 'exists:kontestans,id'],
        ];
    }
}
