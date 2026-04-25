<?php

namespace App\Domains\Api\Event\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends ApiRequest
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
                
        $rules = [
            'name'              => ['required', 'string', 'max:255'],
            'event_date_time'   => ['required', 'date_format:Y-m-d H:i:s'],
            'member_limit'      => ['required', 'integer', 'min:1'],
            'category_id'       => ['required', 'exists:categories,uuid,deleted_at,NULL'],
            'location'          => ['required', 'exists:event_locations,id,deleted_at,NULL'],
            'event_rules'       => ['nullable', 'array'],
            'event_rules.*'     => ['nullable', 'exists:event_rules,uuid,deleted_at,NULL'],
            'event_offers'      => ['nullable', 'array'],
            'event_offers.*'    => ['nullable', 'exists:event_offers,uuid,deleted_at,NULL'],
            'description'       => ['nullable', 'string'],
            'generate_qr'       => ['nullable', 'string', 'in:1,0'],

            'cover_image'       => ['required', 'image', 'max:'.config('constant.image_max_size'), 'mimes:'. implode(',',config('constant.file_extensions.image'))],
        ];
                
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
            'cover_image.image'    => trans('validation.image.image'),
            'cover_image.mimes'    => trans('validation.image.mimes'),
            'cover_image.max'      => trans('validation.max_file', [
                "attribute" => strtolower(trans('api.cruds.event.create_event.cover_image')), 
                'size' => config('constant.image_max_size_in_mb')
            ]),
        ];
    }

    public function attributes()
    {
        return [
            'name'                  => strtolower(trans('api.cruds.event.create_event.name')),
            'event_date_time'       => strtolower(trans('api.cruds.event.create_event.event_date_time')),
            'member_limit'          => strtolower(trans('api.cruds.event.create_event.member_limit')),
            'category_id'           => strtolower(trans('api.cruds.event.create_event.category_id')),
            'location'              => strtolower(trans('api.cruds.event.create_event.location')),
            'event_rules'           => strtolower(trans('api.cruds.event.create_event.event_rules')),
            'event_rules.*'         => strtolower(trans('api.cruds.event.create_event.event_rules')),
            'event_offers'          => strtolower(trans('api.cruds.event.create_event.event_offers')),
            'event_offers.*'        => strtolower(trans('api.cruds.event.create_event.event_offers')),
            'description'           => strtolower(trans('api.cruds.event.create_event.description')),
            'cover_image'           => strtolower(trans('api.cruds.event.create_event.cover_image'))
        ];
    }
}