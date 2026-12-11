<?php

namespace App\Http\Requests\Item;

use App\Enums\ItemType;
use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Item::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ItemType::class)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'location_id' => ['required', 'integer', Rule::exists('locations', 'id')->where('is_active', true)],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_detail' => ['nullable', 'string', 'max:500'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'secret_details' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['required', 'date', 'before_or_equal:today'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'storage_location_id' => ['nullable', 'integer', Rule::exists('storage_locations', 'id')->where('is_active', true)],
            'inventory_code' => ['nullable', 'string', 'max:60'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'latitude.required' => 'Titik koordinat lokasi kejadian wajib dipilih pada peta.',
            'longitude.required' => 'Titik koordinat lokasi kejadian wajib dipilih pada peta.',
            'latitude.between' => 'Nilai latitude harus berada di antara -90 dan 90.',
            'longitude.between' => 'Nilai longitude harus berada di antara -180 dan 180.',
        ];
    }
}
