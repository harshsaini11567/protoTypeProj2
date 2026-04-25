<?php

namespace App\Domains\Admin\MemberManagement\Requests;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userUuid = $this->route('member_management'); 
        return [
            'name'              => [
                'required',
                'regex:/^[a-zA-Z\s]+$/',
                'string',
                'max:255',
                new NoMultipleSpacesRule,
            ],
            'email'             => [
                'required',
                'email',
                'regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i',
                'unique:users,email,' . $userUuid . ',uuid,deleted_at,NULL',
            ],
            'contact_number'    => [
                'required',
                'numeric',
                'unique:users,contact_number,' . $userUuid . ',uuid,deleted_at,NULL',
            ],

            'instagram_handle'  => ['required', 'string', 'max:255'],
            'tiktok'            => ['nullable', 'string', 'max:255'],
            // CITY VALIDATION
            'event_location_id' => ['required','exists:event_locations,id', ],

        ];
    }

    public function messages()
    {
        return [
            'name.regex' => trans('validation.only_characters', ['attribute' => strtolower(trans('cruds.user.fields.name'))]),
             'event_location_id.required' => trans('validation.required', [
                'attribute' => strtolower(trans('cruds.member_management.fields.city'))
            ]),

            'event_location_id.exists' => trans('validation.exists', [
                'attribute' => strtolower(trans('cruds.member_management.fields.city'))
            ]),
        ];
    }

    public function attributes()
    {
        return [
            'name'              => strtolower(trans('cruds.member_management.fields.name')),
            'email'             => strtolower(trans('cruds.member_management.fields.email')),
            'contact_number'    => strtolower(trans('cruds.member_management.fields.contact_number')),
            'instagram_handle'  => strtolower(trans('cruds.member_management.fields.instagram_handle')),
            'tiktok'            => strtolower(trans('cruds.member_management.fields.tiktok')),
            'event_location_id' => strtolower(trans('cruds.member_management.fields.city')),
            // 'venue_name'        => strtolower(trans('cruds.user.fields.venue_name')),
            // 'venue_type'        => strtolower(trans('cruds.user.fields.venue_type')),
            // 'venue_description' => strtolower(trans('cruds.user.fields.venue_description')),
        ];
    }
}
