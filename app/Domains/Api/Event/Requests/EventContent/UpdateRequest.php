<?php

namespace App\Domains\Api\Event\Requests\EventContent;

use App\Http\Requests\ApiRequest;
use App\Rules\AttachmentLimit;
use Illuminate\Support\Facades\Auth;

class UpdateRequest extends ApiRequest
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
        $videoImageMimes = implode(',', array_merge(config('constant.file_extensions.image'), config('constant.file_extensions.video')));
        $rules = [
            'event_id'      => ['required', 'exists:events,uuid,deleted_at,NULL'],
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'files'         => ['nullable', 'array', new AttachmentLimit(auth('api')->user(), $this->input('attachment_ids', []))],
            'files.*'       => ['nullable', 'file', 'mimes:'.$videoImageMimes,
                                function ($attribute, $value, $fail) {
                                    $extension = strtolower($value->getClientOriginalExtension());
                                    if (in_array($extension, config('constant.file_extensions.image'))) {
                                        $maxSize = config('constant.image_max_size'); // in KB
                                        if ($value->getSize() / 1024 > $maxSize) {
                                            $fail("Each image must not exceed " . config('constant.image_max_size_in_mb') . ".");
                                        }
                                    } elseif (in_array($extension, config('constant.file_extensions.video'))) {
                                        $maxSize = config('constant.video_max_size'); // in KB
                                        if ($value->getSize() / 1024 > $maxSize) {
                                            $fail("Each video must not exceed " . config('constant.video_max_size_in_mb') . ".");
                                        }
                                    } else {
                                        $fail("The file must be an image or a video.");
                                    }
                                }
                            ],
        ];
                
        return $rules;
    }

    public function attributes()
    {
        return [
            'event_id' => trans('api.cruds.event.event_pre_content_store.event_id'),
            'title' => trans('api.cruds.event.event_pre_content_store.title'),
            'description' => trans('api.cruds.event.event_pre_content_store.description'),
            'files' => trans('api.cruds.event.event_pre_content_store.files'),
            'files.*' => trans('api.cruds.event.event_pre_content_store.files'),
        ];
    }
}