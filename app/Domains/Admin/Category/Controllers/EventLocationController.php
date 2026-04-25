<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventLocationDataTable;
use App\Domains\Core\Category\Models\EventLocation;
use App\Domains\Admin\Category\Requests\EventLocation\StoreRequest;
use App\Domains\Admin\Category\Requests\EventLocation\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventLocationController extends Controller
{
    public function index(EventLocationDataTable $dataTable)
    {
        abort_if(Gate::denies('event_location_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Category::event_location.index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function create(Request $request)
    {
        abort_if(Gate::denies('event_location_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $viewHTML = view('Category::event_location.create')->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('event_location_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $inputs = $request->only(['name']);
            $inputs['created_by'] = auth('web')->id();

            EventLocation::create($inputs);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.add_record'),
            ], 200);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('event_location_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if ($request->ajax()) {
            try {
                $eventLocation = EventLocation::where('uuid', $id)->firstOrFail();
                $viewHTML = view('Category::event_location.show', compact('eventLocation'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('event_location_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $eventLocation = EventLocation::where('uuid', $id)->firstOrFail();
            $viewHTML = view('Category::event_location.edit', compact('eventLocation'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('event_location_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $eventLocation = EventLocation::where('uuid', $id)->firstOrFail();
            $eventLocation->update([
                'name' => $request->name,
                'updated_by' => auth('web')->id(),
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record'),
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('event_location_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $eventLocation = EventLocation::where('uuid', $id)->firstOrFail();

                if($eventLocation->events()->count() > 0){
                    return response()->json(['success' => false, 'error' => trans('messages.event_category.has_event_error')], 400);
                }
                
                $eventLocation->deleted_by = auth('web')->id();
                $eventLocation->save();

                $eventLocation->delete(); 

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => trans('messages.crud.delete_record'),
                ]);
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }
        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }
}
