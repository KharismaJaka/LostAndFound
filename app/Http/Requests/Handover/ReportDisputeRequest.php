<?php

namespace App\Http\Requests\Handover;

use Illuminate\Foundation\Http\FormRequest;

class ReportDisputeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $claim = $this->route('claim');

        return $claim !== null && ($this->user()?->can('confirmReceipt', $claim) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'dispute_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }
}
