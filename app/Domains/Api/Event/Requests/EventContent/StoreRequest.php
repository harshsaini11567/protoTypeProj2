<?php

namespace App\Domains\Api\Event\Requests\EventContent;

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
        $authUser = auth('api')->user();
        $videoImageMimes = implode(',', array_merge(config('constant.file_extensions.image'), config('constant.file_extensions.video')));
        $rules = [
            'event_id'    => ['required', 'exists:events,uuid,deleted_at,NULL'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'files'       => ['nullable', 'array'],
        ];

        // Add validation for each file
        $rules['files.*'] = [
            'nullable',
            'file',
            'mimes:' . $videoImageMimes,
            function ($attribute, $value, $fail) use ($authUser) {
                $extension = strtolower($value->getClientOriginalExtension());

                // Check size limits
                if (in_array($extension, config('constant.file_extensions.image'))) {
                    $maxSize = config('constant.image_max_size'); // KB
                    if ($value->getSize() / 1024 > $maxSize) {
                        $fail("Each image must not exceed " . config('constant.image_max_size_in_mb') . " MB.");
                    }
                } elseif (in_array($extension, config('constant.file_extensions.video'))) {
                    $maxSize = config('constant.video_max_size'); // KB
                    if ($value->getSize() / 1024 > $maxSize) {
                        $fail("Each video must not exceed " . config('constant.video_max_size_in_mb') . " MB.");
                    }
                } else {
                    $fail("The file must be an image or a video.");
                }
            }
        ];

        $rules['files'][] = function ($attribute, $value, $fail) use ($authUser) {
            if (!is_array($value)) return;

            $images = 0;
            $videos = 0;

            foreach ($value as $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                if (in_array($ext, config('constant.file_extensions.image'))) $images++;
                if (in_array($ext, config('constant.file_extensions.video'))) $videos++;
            }

            // Basic plan restrictions
            // if ($authUser->has_basic_plan) {
            //     if ($images > config('constant.basic_plan_image_limit')) {
            //         $fail(trans("validation.basic_plan_image_limit", ['limit' => config('constant.basic_plan_image_limit')]));
            //     }

            //     if ($videos > config('constant.basic_plan_video_limit')) {
            //         $errorMessage = trans("validation.basic_plan_video_limit", ['limit' => config('constant.basic_plan_video_limit')]);
            //         if (config('constant.basic_plan_video_limit') == 0) {
            //             $errorMessage = trans("validation.basic_plan_no_video");
            //         }
            //         $fail($errorMessage);
            //     }
            // }

            // max limits  for images and videos for all users
            if ($images > config('constant.content_max_upload_images')) {
                $fail("You can upload a maximum of " . config('constant.content_max_upload_images') . " images.");
            }

            if ($videos > config('constant.content_max_upload_videos')) {
                $fail("You can upload a maximum of " . config('constant.content_max_upload_videos') . " videos.");
            }

        };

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
