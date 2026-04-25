<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventMemberDataTable;
use App\Domains\Core\Event\Models\EventMember;
use App\Domains\Core\Event\Models\Event;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EventMemberController extends Controller
{
    public function index(EventMemberDataTable $dataTable, Request $request)
    {

        // dd("sdfsdfsd");
        abort_if(Gate::denies('event_access'), Response::HTTP_FORBIDDEN);

        $eventId = $request->get('event_id');

        if ($eventId) {
            $event = Event::select('name')->find($eventId);
            $dataTable->with(['event_id' => $eventId]);
        }
        // dd($eventId);

        return $dataTable->render('Category::event_member.index', [
            'eventId' => $eventId,
            'event' => $event,
        ]);
    }


    public function show($uuid)
    {
        abort_if(Gate::denies('event_member_show'), Response::HTTP_FORBIDDEN);

        $member = EventMember::with(['event', 'member', 'invitedBy'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'htmlView' => view('Category::event_member.show', [
                'member' => $member,
                'eventName' => $member->event?->name ?? '-',
                'memberName' => $member->member?->name ?? '-',
                'invitedByName' => $member->invitedBy?->name ?? '-',
            ])->render(),
        ]);
    }

    // public function create()
    // {
    //     abort_if(Gate::denies('event_create'), Response::HTTP_FORBIDDEN);

    //     return response()->json([
    //         'success' => true,
    //         'htmlView' => view('Category::event_member.create')->render()
    //     ]);
    // }

    // public function store(Request $request)
    // {
    //     abort_if(Gate::denies('event_create'), Response::HTTP_FORBIDDEN);

    //     DB::beginTransaction();
    //     try {
    //         EventMember::create($request->only([
    //             'event_id',
    //             'member_id',
    //             'invited_by',
    //             'status',
    //             'is_event_attended',
    //         ]));

    //         DB::commit();
    //         return response()->json(['success' => true, 'message' => trans('messages.crud.add_record')]);
    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
    //     }
    // }

    // public function edit($uuid)
    // {
    //     abort_if(Gate::denies('event_edit'), Response::HTTP_FORBIDDEN);

    //     $member = EventMember::where('uuid', $uuid)->firstOrFail();

    //     return response()->json([
    //         'success' => true,
    //         'htmlView' => view('Category::event_member.edit', compact('member'))->render()
    //     ]);
    // }

    // public function update(Request $request, $uuid)
    // {
    //     abort_if(Gate::denies('event_edit'), Response::HTTP_FORBIDDEN);

    //     DB::beginTransaction();
    //     try {
    //         $member = EventMember::where('uuid', $uuid)->firstOrFail();

    //         $member->update($request->only([
    //             'status',
    //             'is_event_attended'
    //         ]));

    //         DB::commit();
    //         return response()->json(['success' => true, 'message' => trans('messages.crud.update_record')]);
    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
    //     }
    // }

    public function destroy($uuid)
    {
        abort_if(Gate::denies('event_delete'), Response::HTTP_FORBIDDEN);

        DB::beginTransaction();
        try {
            $member = EventMember::where('uuid', $uuid)->firstOrFail();
            $member->delete();

            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.delete_record')]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }
}
