<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventDataTable;
use App\Domains\Admin\Category\Mail\EventStatusChangeMail;
use App\Domains\Core\Event\Models\Event;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class EventController extends Controller
{
    public function index(EventDataTable $dataTable)
    {
        abort_if(Gate::denies('event_access'), Response::HTTP_FORBIDDEN);
        return $dataTable->render('Category::event.index');
    }

    public function show($uuid)
    {
        abort_if(Gate::denies('event_show'), Response::HTTP_FORBIDDEN);

        $event = Event::with(['category', 'createdBy'])->where('uuid', $uuid)->firstOrFail();

        // dd($event->cover_image_url);

        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event.show', [
                'event' => $event,
                'categoryName' => $event->category?->name ?? '-',
                'hostName' => $event->createdBy?->name ?? '-',
            ])->render(),
        ]);
    }

    public function update(Request $request, $uuid)
    {
        abort_if(Gate::denies('event_edit'), Response::HTTP_FORBIDDEN);

        DB::beginTransaction();

        try {
            $event = Event::with(['createdBy'])->where('uuid', $uuid)->firstOrFail();

            //  Only allow approve & reject for upcoming events
            if (in_array($request->status, [1, 2]) && $event->event_date_time <= now()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only upcoming events can be approved or rejected.'
                ], 400);
            }


            $status = $request->status == 1 ? 'approved' : ($request->status == 2 ? 'reject' : 'pending');

            $eventCreatedBy = $event->createdBy;
            if($status == 'approved'){
                if($eventCreatedBy){
                    // Send Notifications
                    sendUserNotification($eventCreatedBy->id, 'event_approved_by_admin_title', 'event_approved_by_admin_message', 'event_approved_by_admin', null, false,
                        [
                            'user' => auth('web')->user()->id,
                            'event_id' => $event->uuid,
                            'event_name' => $event->name
                        ]
                    );

                    // Send Email
                    Mail::to($eventCreatedBy->email)->queue(new EventStatusChangeMail($eventCreatedBy->name, $event, 'approved'));
                }
            } else if($status == 'reject') {
                if($eventCreatedBy){
                    // Send Notifications
                    sendUserNotification($eventCreatedBy->id, 'event_rejected_by_admin_title', 'event_rejected_by_admin_message', 'event_rejected_by_admin', null, false,
                        [
                            'user' => auth('web')->user()->id,
                            'event_id' => $event->uuid,
                            'event_name' => $event->name
                        ]
                    );

                    // Send Email
                    Mail::to($eventCreatedBy->email)->queue(new EventStatusChangeMail($eventCreatedBy->name, $event, 'rejected'));
                }
            }

            $event->update(['status' => $status]);

            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.update_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function destroy($uuid)
    {
        abort_if(Gate::denies('event_delete'), Response::HTTP_FORBIDDEN);

        DB::beginTransaction();
        try {
            $event = Event::where('uuid', $uuid)->firstOrFail();

            // $event->eventRules()->detach();
            // $event->eventOffers()->detach();
            
            // $event->invitedMembers()->delete();
            // $event->eventReviews()->delete();
            // $event->eventContents()->delete();

            // $event->uploads()->each(function ($upload) {
            //     if (file_exists(storage_path('app/public/' . $upload->file_path))) {
            //         @unlink(storage_path('app/public/' . $upload->file_path));
            //     }
            //     $upload->delete();
            // });

            $event->delete();

            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.delete_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    } 

    public function exportEventCsv(Request $request)
    {
        // Ensure only authorized users can export
        abort_if(Gate::denies('event_csv'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // Base query: only future events
        $query = Event::with(['category', 'createdBy'])
            ->where('event_date_time', '>=', now());

        // Log export for audit
        activity()
            ->performedOn(new Event)
            ->causedBy(auth()->user())
            ->withProperties(['export_type' => 'event_csv'])
            ->log('Event CSV Exported');

        $filename = 'Events_' . str_replace([',', ' ', ':'], ['', '_', '-'], now()->format(config('constant.date_format.date_time'))) . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Top summary
            $totalEvents = $query->count();
            fputcsv($handle, ['Total Events', $totalEvents]);
            fputcsv($handle, ['']); // Blank row

            // Header row
            fputcsv($handle, [
                'S.No',
                'Event Name',
                'Category',
                'Host',
                'Event Date & Time',
            ]);

            // Data rows
            $index = 1;
            foreach ($query->cursor() as $event) {
                $eventStartDate = $event->event_date_time
                    ? Carbon::parse($event->event_date_time)->format(config('constant.frontend_date_format.date_time'))
                    : '-';

                $eventEndDate = $event->event_end_date_time
                    ? Carbon::parse($event->event_end_date_time)->format(config('constant.frontend_date_format.date_time'))
                    : '-';    

                fputcsv($handle, [
                    $index,
                    $event->name ?? '-',
                    $event->category?->name ?? '-',
                    $event->createdBy?->name ?? '-',
                    $eventStartDate,
                    $eventEndDate
                ]);

                $index++;
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Cache-Control' => 'no-store',
        ]);
    }
}
