<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\File;

class StoreJobApplicationRequest extends StoreContactMessageRequest
{
    /** @return array<string, array<int, ValidationRule|File|string>> */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'attachment' => ['nullable', File::types(['pdf', 'doc', 'docx'])->extensions(['pdf', 'doc', 'docx'])->max('5mb')],
            'marketing_consent' => ['boolean'],
        ];
    }
}
