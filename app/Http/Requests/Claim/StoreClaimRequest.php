<?php

namespace App\Http\Requests\Claim;

use App\Models\Claim;
use Illuminate\Foundation\Http\FormRequest;

class StoreClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $item !== null && ($this->user()?->can('create', [Claim::class, $item]) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ownership_description' => ['required', 'string', 'min:15', 'max:2000'],
            'lost_item_id' => ['nullable', 'integer', 'exists:items,id'],
            'evidences' => ['nullable', 'array', 'max:4'],
            'evidences.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ];
    }
}
