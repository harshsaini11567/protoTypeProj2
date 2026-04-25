<?php

namespace App\Rules;

use App\Domains\Core\Event\Models\EventContent;
use Illuminate\Contracts\Validation\ValidationRule;

class AttachmentLimit implements ValidationRule
{
    protected $authUser;
    protected $existingAttachments;
    protected $attachmentIdsToRemove;

    public function __construct($authUser, $attachmentIdsToRemove = [])
    {
        $this->authUser = $authUser;
        $this->attachmentIdsToRemove = $attachmentIdsToRemove;
    }

    /**
     * Validate the attribute.
     *
     * @param string $attribute
     * @param mixed $value
     * @param callable $fail
     * @return void
     */
    public function validate($attribute, $value, $fail): void
    {
        if (!is_array($value)) {
            $value = [];
        }

        $eventContentId = request()->route('content_id', null);
        if(!empty($eventContentId)){
            $eventContent = EventContent::whereUuid($eventContentId)->first();

            // Count existing attachments after removing attachments to delete
            $existingImages = $eventContent->attachments()->where('file_type', 'image')->whereNotIn('id', $this->attachmentIdsToRemove)->count();
            $existingVideos = $eventContent->attachments()->where('file_type', 'video')->whereNotIn('id', $this->attachmentIdsToRemove)->count();
        }
        // Count new uploads
        $newImages = 0;
        $newVideos = 0;

        foreach ($value as $file) {
            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, config('constant.file_extensions.image'))) $newImages++;
            if (in_array($ext, config('constant.file_extensions.video'))) $newVideos++;
        }

        $totalImages = $existingImages + $newImages;
        $totalVideos = $existingVideos + $newVideos;

        // Basic plan limits
        if ($this->authUser->has_basic_plan) {
            $imageLimit = config('constant.basic_plan_image_limit');
            $videoLimit = config('constant.basic_plan_video_limit');

            if ($totalImages > $imageLimit) {
                $fail(trans("validation.basic_plan_image_limit", ['limit' => $imageLimit]));
            }

            if ($totalVideos > $videoLimit) {
                $errorMessage = $videoLimit == 0
                    ? trans("validation.basic_plan_no_video")
                    : trans("validation.basic_plan_video_limit", ['limit' => $videoLimit]);
                $fail($errorMessage);
            }
        }
    }
}
