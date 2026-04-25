<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventContentDataTable;
use App\Domains\Core\Event\Models\EventContent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EventContentController extends Controller
{
    public function index(EventContentDataTable $dataTable)
    {
        abort_if(Gate::denies('event_content_access'), Response::HTTP_FORBIDDEN);
        return $dataTable->render('Category::event_content.index');
    }

    public function create()
    {
        abort_if(Gate::denies('event_content_create'), Response::HTTP_FORBIDDEN);
        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_content.create')->render()
        ]);
    }

    public function store(Request $request)
    {
        abort_if(Gate::denies('event_content_create'), Response::HTTP_FORBIDDEN);
        DB::beginTransaction();
        try {
            EventContent::create($request->only(['title', 'description', 'status']));
            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.add_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function show($uuid)
    {
        abort_if(Gate::denies('event_content_show'), Response::HTTP_FORBIDDEN);
        $eventContent = EventContent::with(['event', 'event.createdBy'])->where('uuid', $uuid)->firstOrFail();
    
        $attachmentUrls = $eventContent->event_attachment_urls ?? [];
        $eventContent->attachment_urls = $attachmentUrls;

        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_content.show', [
                'eventContent' => $eventContent,
                'eventName'    => $eventContent->event?->name ?? '-',
                'hostName'     => $eventContent->event?->createdBy?->name ?? '-',
            ])->render(),
        ]);
        // return response()->json([
        //     'success' => true,
        //     'htmlView' => view('Category::event_content.show', compact('eventContent'))->render()
        // ]);
    }

    public function edit($uuid)
    {
        abort_if(Gate::denies('event_content_edit'), Response::HTTP_FORBIDDEN);
        $eventContent = EventContent::where('uuid', $uuid)->firstOrFail();
        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_content.edit', compact('eventContent'))->render()
        ]);
    }

    public function update(Request $request, $uuid)
    {
        abort_if(Gate::denies('event_content_edit'), Response::HTTP_FORBIDDEN);

        DB::beginTransaction();
        try {
            $eventContent = EventContent::where('uuid', $uuid)->firstOrFail();

            // Update only the status if provided
            if ($request->has('status')) {
                $status = $request->status == 1 ? 'approved' : ($request->status == 2 ? 'reject' : 'pending');
                $eventContent->update(['status' => $status]);
            } else {
                $eventContent->update($request->only(['title', 'description', 'status']));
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
        abort_if(Gate::denies('event_content_delete'), Response::HTTP_FORBIDDEN);
        DB::beginTransaction();
        try {
            $eventContent = EventContent::where('uuid', $uuid)->firstOrFail();
            $eventContent->delete();    
            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.delete_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }
}
