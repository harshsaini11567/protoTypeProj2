<?php

namespace App\Domains\Admin\VenueType\Requests;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // update if you want permission checks
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $venueTypeId = $this->route('venue_type'); 

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                new NoMultipleSpacesRule,
                Rule::unique('venue_types', 'name')
                    ->ignore($venueTypeId)   
                    ->whereNull('deleted_at'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => strtolower(trans('cruds.venue_type.fields.name')),
        ];
    }
}
