<?php

namespace App\Domains\Admin\User\Requests;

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
        $userUuid = $this->route('user');
        return [
            'name'              => ['required', 'regex:/^[a-zA-Z\s]+$/', 'string', 'max:255', new NoMultipleSpacesRule],
            // 'username'          => ['required', 'string', 'min:3', 'max:20', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,username,'. $userUuid.',uuid,deleted_at,NULL'],
            'email'             => ['required','email:dns','regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i', 'unique:users,email,'. $userUuid.',uuid,deleted_at,NULL'],
            'contact_number'    => [ 'required', 'numeric', 'regex:/^[6-9]\d{9}$/', 'unique:users,contact_number,'. $userUuid.',uuid,deleted_at,NULL'],

            'role'   => ['required','exists:roles,id'],
        ];
    }

    public function messages()
    {
        return [
            'name.regex' => trans('validation.only_characters', ['attribute' => strtolower(trans('cruds.user.fields.name'))]),
            'password.regex' => trans('validation.password.regex', ["attribute" => strtolower(trans('cruds.user.fields.password'))]),
            'contact_number.regex'    => 'Please enter a valid phone number (10 digits, starting with 6-9).',
        ];
    }

    public function attributes()
    {
        return [
            'name'      => strtolower(trans('cruds.user.fields.name')),
            // 'username'      => strtolower(trans('cruds.user.fields.username')),
            'email'     => strtolower(trans('cruds.user.fields.email')),
            'contact_number'     => strtolower(trans('cruds.user.fields.contact_number')),
            'password'  => strtolower(trans('cruds.user.fields.password')),
            'role'      => strtolower(trans('cruds.user.fields.role'))
        ];
    }
}
