<?php

namespace App\Domains\Api\HostManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Auth;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = Auth::id();
        $user = Auth::user();
        
        // Check if user has host role
        $hostRoleId = config('constant.roles.host', 3);
        $isHost = $user->roles->contains('id', $hostRoleId);
        
        $rules = [
            'name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'string', 'max:255'],
            'instagram_handle' => ['required', 'string', 'max:255'],
            'tiktok' => ['nullable', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'max:2048'],
        ];
        
        // Add venue fields only for host role
        if ($isHost) {
            $rules['company_name'] = ['required', 'string', 'max:255'];
            $rules['venue_name'] = ['required', 'string', 'max:255'];
            $rules['venue_type'] = ['required', 'exists:venue_types,uuid,deleted_at,NULL'];
            $rules['venue_description'] = ['required', 'string', 'max:1000'];
        }
        
        return $rules;
    }

    /**
     * Get custom validation messages
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => trans('api.validation.name.required'),
            'name.regex' => trans('api.validation.name.regex'),
            'instagram_handle.required' => trans('api.validation.instagram_handle.required'),
            'venue_name.required' => trans('api.validation.venue_name.required'),
            'venue_type.required' => trans('api.validation.venue_type.required'),
            'venue_type.integer' => trans('api.validation.venue_type.integer'),
            'venue_type.min' => trans('api.validation.venue_type.min'),
            'venue_description.required' => trans('api.validation.venue_description.required'),
            'venue_description.max' => trans('api.validation.venue_description.max'),
            'profile_image.image' => trans('api.validation.profile_image.image'),
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422)
        );
    }
}