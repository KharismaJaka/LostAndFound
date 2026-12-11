<?php

namespace App\Http\Requests\Item;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $item !== null && ($this->user()?->can('update', $item) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $item = $this->route('item');
        $alreadyHasCoordinates = $item instanceof Item && $item->hasCoordinates();
        $latPresence = $alreadyHasCoordinates ? 'sometimes' : 'nullable';
        $lngPresence = $alreadyHasCoordinates ? 'sometimes' : 'nullable';

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'location_id' => ['required', 'integer', Rule::exists('locations', 'id')->where('is_active', true)],
            'latitude' => array_filter([
                $latPresence,
                $alreadyHasCoordinates ? 'required' : null,
                'required_with:longitude',
                'numeric',
                'between:-90,90',
            ]),
            'longitude' => array_filter([
                $lngPresence,
                $alreadyHasCoordinates ? 'required' : null,
                'required_with:latitude',
                'numeric',
                'between:-180,180',
            ]),
            'location_detail' => ['nullable', 'string', 'max:500'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'secret_details' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['required', 'date', 'before_or_equal:today'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'latitude.required' => 'Titik koordinat lokasi pada laporan ini wajib dipilih secara lengkap.',
            'longitude.required' => 'Titik koordinat lokasi pada laporan ini wajib dipilih secara lengkap.',
            'latitude.required_with' => 'Latitude wajib diisi berpasangan dengan longitude.',
            'longitude.required_with' => 'Longitude wajib diisi berpasangan dengan latitude.',
            'latitude.between' => 'Nilai latitude harus berada di antara -90 dan 90.',
            'longitude.between' => 'Nilai longitude harus berada di antara -180 dan 180.',
        ];
    }
}
