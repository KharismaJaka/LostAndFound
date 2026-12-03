<?php

namespace App\Http\Requests\Admin;

use App\Enums\AccountStatus;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage', User::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                AccountStatus::Active->value,
                AccountStatus::Inactive->value,
                AccountStatus::Rejected->value,
            ])],
            'reason' => [
                Rule::requiredIf(fn () => $this->input('status') === AccountStatus::Rejected->value),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
