<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransportRouteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['admin', 'supervisor']) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $route = $this->route('transport_route');

        return [
            'route_code' => ['required', 'string', 'max:40', Rule::unique('transport_routes')->ignore($route)],
            'name' => ['required', 'string', 'max:120'],
            'origin' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:120', 'different:origin'],
            'distance_km' => ['required', 'numeric', 'min:0.1'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'inactive', 'temporary_closed'])],
            'google_maps_url' => ['nullable', 'url', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'stops' => ['nullable', 'array'],
            'stops.*.name' => ['nullable', 'string', 'max:120'],
            'stops.*.distance_from_origin_km' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
