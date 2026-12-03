<?php

namespace App\Http\Requests\Claim;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        $claim = $this->route('claim');

        return $claim !== null && ($this->user()?->can('review', $claim) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'pickup_information' => [
                Rule::requiredIf(fn () => $this->input('decision') === 'approve'),
                'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
            'rejection_reason' => [
                Rule::requiredIf(fn () => $this->input('decision') === 'reject'),
                'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
        ];
    }
}
