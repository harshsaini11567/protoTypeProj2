<?php

namespace App\Domains\Api\Event\Controllers;

use App\Domains\Api\Event\Requests\EventContent\StoreRequest as EventContentStoreRequest;
use App\Domains\Api\Event\Requests\EventContent\UpdateRequest as EventContentUpdateRequest;
use App\Http\Controllers\APIController;
use App\Domains\Core\Event\Models\Event;
use App\Domains\Core\Event\Models\EventContent;
use App\Domains\Core\Event\Models\EventContentLike;
use App\Domains\Core\Event\Models\EventReview;
use App\Domains\Core\Event\Services\EventService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventContentController extends APIController
{
    protected $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    public function eventContentStore(EventContentStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $event = Event::where('uuid', $request->event_id)->first();

            if(!$event){
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            // if($event->event_date_time < now()){
            //     return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            // }

            $this->eventService->createUpdateEventContent($request, $event->id);
            
            DB::commit();
            return $this->apiSuccess(['event_id' => $event->uuid, 'is_event_completed' => true], trans('api.pre_content_added'));
            
        } catch (\Throwable $th) {
        
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function eventContents($id){
        try {
            $event = Event::where('uuid', $id)->select('id')->first();
            if(!$event){
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            $eventContents = $this->eventService->getEventContents($event->id, true);

            return $this->apiSuccess([
                'event_contents' => $eventContents,
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function eventContentDetail($eventId, $contentId){
        try {
            $userId = request()->user()->id;

            $event = Event::whereUuid($eventId)/* ->whereCreatedBy($userId) */->select('id')->first();
            if(!$event){
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            $eventContent = EventContent::with('event:id,uuid,name,location,event_date_time')
            ->whereUuid($contentId)->whereEventId($event->id)
            ->select('id', 'uuid', 'title', 'description', 'event_id', 'created_at')
            ->first();
            if(!$eventContent){
                return $this->apiError(trans('api.event_content_not_found'), 'event_content_not_found', [], 404);
            }

            $eventContentData = [
                'id'            => $eventContent->uuid,
                'title'         => $eventContent->title,
                'like_count'    => $eventContent->like_count ?? 0,
                'description'   => $eventContent->description,
                'attachments'   => $eventContent->event_attachment_urls,
                'is_liked'      => $eventContent->likes()->where('member_id', auth('api')->id())->exists(),

                'event_id'      => $eventContent->event?->uuid ?? '',
                'event_name'    => $eventContent->event?->name ?? '',
                'event_location' => $eventContent->event?->eventLocation?->name ?? '',
                'event_date_time' => $eventContent->event?->event_date_time->translatedFormat(config('constant.date_format.date_time')),
            ];

            return $this->apiSuccess([
                'event_content_detail' => $eventContentData,
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function editEventContent($eventId, $contentId){
        try {
            $userId = request()->user()->id;

            $event = Event::where('uuid', $eventId)
            ->where('created_by', $userId)
            ->select('id', 'uuid', 'event_date_time')
            ->first();
    
            if(!$event){
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            // if($event->event_date_time < now()){
            //     return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            // }

            $eventContent = EventContent::with('event:id,uuid,name,location,event_date_time')
            ->whereUuid($contentId)->whereEventId($event->id)
            ->select('id', 'uuid', 'title', 'description', 'event_id')
            ->first();
            if(!$eventContent){
                return $this->apiError(trans('api.event_content_not_found'), 'event_content_not_found', [], 404);
            }

            $eventContentData = [
                'id' => $eventContent->uuid,
                'title' => $eventContent->title,
                'description' => $eventContent->description,

                'event_id' => $eventContent->event?->uuid
            ];

            $attachmentData = $eventContent->attachments()->get()->map(function($attachment){
                return [
                    'id' => $attachment->id,
                    'url' => $attachment->file_url,
                ];
            });

            $eventContentData['attachments'] = $attachmentData;
            
            return $this->apiSuccess([
                'event_content_detail' => $eventContentData,
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function updateEventContent(EventContentUpdateRequest $request, $contentId){
        DB::beginTransaction();
        try {
            $event = Event::where('uuid', $request->event_id)->first();

            if(!$event){
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if($event->event_date_time < now()){
                return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            }

            $eventContent = EventContent::whereUuid($contentId)->whereEventId($event->id)->first();
            if(!$eventContent){
                return $this->apiError(trans('api.event_content_not_found'), 'event_content_not_found', [], 404);
            }

            $eventContent = $this->eventService->createUpdateEventContent($request, '', $eventContent);
            
            DB::commit();
            return $this->apiSuccess([], trans('api.event_content_updated'));
            
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function deleteEventContent($id){
        DB::beginTransaction();
        try {
            $eventContent = EventContent::whereUuid($id)->first();

            if(!$eventContent){
                return $this->apiError(trans('api.event_content_not_found'), 'event_content_not_found', [], 404);
            }

            if($eventContent->attachments()->count() > 0){
                foreach($eventContent->attachments as $attachment){
                    if(Storage::disk('public')->exists($attachment->file_path)){
                        deleteFile($attachment->id);
                    }
                }
            }

            $eventContent->delete();

            DB::commit();
            return $this->apiSuccess([], trans('api.event_content_delete'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getContents(){
        try {
            
            $eventContents = $this->eventService->getEventContents(null, true);

            return $this->apiSuccess([
                'event_contents' => $eventContents,
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function likeEventContent($id){
        DB::beginTransaction();
        try {
            $eventContent = EventContent::whereUuid($id)->first();

            if(!$eventContent){
                return $this->apiError(trans('api.event_content_not_found'), 'event_content_not_found', [], 404);
            }

            $eventContentLike = EventContentLike::checkIds($eventContent->id, auth('api')->id())->first();
            if($eventContentLike){
                $eventContentLike->delete();
            } else {
                EventContentLike::create([
                    'event_content_id' => $eventContent->id,
                    'member_id' => auth('api')->id(),
                ]);
            }

            DB::commit();

            if($eventContent->like_count == 1){
                return $this->apiSuccess(['like_count' => $eventContent->like_count], trans('api.event_content_liked'));
            } else {
                return $this->apiSuccess(['like_count' => $eventContent->like_count], trans('api.event_content_unliked'));
            }


        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }
}