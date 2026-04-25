<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventReviewDataTable;
use App\Domains\Core\Event\Models\EventReview;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EventReviewController extends Controller
{
    public function index(EventReviewDataTable $dataTable)
    {
        abort_if(Gate::denies('event_review_access'), Response::HTTP_FORBIDDEN);
        return $dataTable->render('Category::event_review.index');
    }

    public function create()
    {
        abort_if(Gate::denies('event_review_create'), Response::HTTP_FORBIDDEN);
        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_review.create')->render()
        ]);
    }

    public function store(Request $request)
    {
        abort_if(Gate::denies('event_review_create'), Response::HTTP_FORBIDDEN);
        DB::beginTransaction();
        try {
            EventReview::create($request->only(['title', 'description', 'status']));
            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.add_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function show($uuid)
    {
        abort_if(Gate::denies('event_review_show'), Response::HTTP_FORBIDDEN);
        $eventReview = EventReview::with(['event', 'event.createdBy'])->where('uuid', $uuid)->firstOrFail();

        $attachmentUrls = $eventReview->event_review_attachment_urls ?? [];
        $eventReview->attachment_urls = $attachmentUrls;
        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_review.show', [
                'eventReview' => $eventReview,
                'eventName'    => $eventReview->event?->name ?? '-',
                'hostName'     => $eventReview->event?->createdBy?->name ?? '-',
            ])->render(),
        ]);
        // return response()->json([
        //     'success' => true,
        //     'htmlView' => view('Category::event_review.show', compact('eventReview'))->render()
        // ]);
    }

    public function edit($uuid)
    {
        abort_if(Gate::denies('event_review_edit'), Response::HTTP_FORBIDDEN);
        $eventReview = EventReview::where('uuid', $uuid)->firstOrFail();
        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_review.edit', compact('eventReview'))->render()
        ]);
    }

    public function update(Request $request, $uuid)
    {
        abort_if(Gate::denies('event_review_edit'), Response::HTTP_FORBIDDEN);

        DB::beginTransaction();
        try {
            $eventReview = EventReview::where('uuid', $uuid)->firstOrFail();

            // Update only the status if provided
            if ($request->has('status')) {
                $status = $request->status == 1 ? 'approved' : ($request->status == 2 ? 'reject' : 'pending');
                $eventReview->update(['status' => $status]);
            } else {
                $eventReview->update($request->only(['title', 'description', 'status']));
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.update_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }


    public function destroy($uuid)
    {
        abort_if(Gate::denies('event_review_delete'), Response::HTTP_FORBIDDEN);
        DB::beginTransaction();
        try {
            $eventReview = EventReview::where('uuid', $uuid)->firstOrFail();
            $eventReview->delete();    
            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.delete_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }
}
