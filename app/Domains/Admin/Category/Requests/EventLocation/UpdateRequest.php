<?php

namespace App\Domains\Admin\Category\Requests\EventLocation;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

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
        $eventLocationId = $this->route('event_location'); // this gets the ID from the route

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                new NoMultipleSpacesRule,
                'unique:event_locations,name,' . $eventLocationId . ',uuid,deleted_at,NULL', // ignore current record
            ],
        ];
    }


    public function attributes()
    {
        return [
            'name' => strtolower(trans('cruds.event_location.fields.name')),
        ];
    }
}
