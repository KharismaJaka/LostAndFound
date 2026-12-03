<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReceiveItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $item !== null && ($this->user()?->can('receive', $item) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'storage_location_id' => ['required', 'integer', Rule::exists('storage_locations', 'id')->where('is_active', true)],
            'inventory_code' => ['nullable', 'string', 'max:60'],
        ];
    }
}
