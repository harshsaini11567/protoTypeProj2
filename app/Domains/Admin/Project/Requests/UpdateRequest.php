<?php

namespace App\Domains\Admin\User\Requests;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userUuid = $this->route('user'); // UUID

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s]+$/',
                new NoMultipleSpacesRule
            ],

            'email' => [
                'required',
                'email:dns',
                'regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i',
                Rule::unique('users', 'email')
                    ->ignore($userUuid, 'uuid')
                    ->whereNull('deleted_at'),
            ],

            'contact_number' => [
                'required',
                'digits:10', // ✅ better than numeric
                'regex:/^[6-9]\d{9}$/',
                Rule::unique('users', 'contact_number')
                    ->ignore($userUuid, 'uuid')
                    ->whereNull('deleted_at'),
            ],

            'role' => [
                'required',
                Rule::exists('roles', 'id')
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.regex' => 'Name should contain only alphabets and spaces.',
            'contact_number.regex' => 'Please enter a valid phone number (10 digits, starting with 6-9).',
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'name',
            'email' => 'email',
            'contact_number' => 'contact number',
            'role' => 'role',
        ];
    }
}