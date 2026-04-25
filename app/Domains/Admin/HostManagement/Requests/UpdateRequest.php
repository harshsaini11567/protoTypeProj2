<?php

namespace App\Domains\Admin\HostManagement\Requests;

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
        $userUuid = $this->route('host_management'); 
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
            'venue_name'        => ['nullable', 'string', 'max:255'],
            'venue_type'        => ['nullable', 'string'],
            'venue_description' => ['nullable', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'name.regex'           => trans('validation.only_characters', ['attribute' => strtolower(trans('cruds.user.fields.name'))]),
        ];
    }

    public function attributes()
    {
        return [
            'name'              => strtolower(trans('cruds.host_management.fields.name')),
            'email'             => strtolower(trans('cruds.host_management.fields.email')),
            'contact_number'    => strtolower(trans('cruds.host_management.fields.contact_number')),
            'instagram_handle'  => strtolower(trans('cruds.host_management.fields.instagram_handle')),
            'tiktok'            => strtolower(trans('cruds.host_management.fields.tiktok')),
            'venue_name'        => strtolower(trans('cruds.host_management.fields.venue_name')),
            'venue_type'        => strtolower(trans('cruds.host_management.fields.venue_type')),
            'venue_description' => strtolower(trans('cruds.host_management.fields.venue_description')),
        ];
    }
}
