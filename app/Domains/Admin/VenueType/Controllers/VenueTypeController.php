<?php

namespace App\Domains\Admin\VenueType\Controllers;
use App\Domains\Admin\VenueType\DataTables\VenueTypeDataTable;
use App\Domains\Core\VenueType\Models\VenueType;
use App\Domains\Admin\VenueType\Requests\StoreRequest;
use App\Domains\Admin\VenueType\Requests\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Support\Facades\Auth;

class VenueTypeController extends Controller
{
    public function index(VenueTypeDataTable $dataTable)
    {
        abort_if(Gate::denies('venue_type_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            return $dataTable->render('VenueType::index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function create(Request $request)
    {
        abort_if(Gate::denies('venue_type_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $viewHTML = view('VenueType::create')->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('venue_type_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();
        try {
            $inputs = $request->only(['name']);
            $inputs['created_by'] = auth('web')->id();

            $venueType = VenueType::create($inputs);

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
        abort_if(Gate::denies('venue_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            try {
                $venueType = VenueType::where('uuid', $id)->firstOrFail();
                $viewHTML = view('VenueType::show', compact('venueType'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('venue_type_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $venueType = VenueType::where('uuid', $id)->firstOrFail();
            $viewHTML = view('VenueType::edit', compact('venueType'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('venue_type_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();
        try {
            $venueType = VenueType::where('uuid', $id)->firstOrFail();
            $venueType->update([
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
        abort_if(Gate::denies('venue_type_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $venueType = VenueType::where('uuid', $id)->firstOrFail();
                $venueType->deleted_by = auth('web')->id();
                $venueType->save();
                $venueType->delete(); // soft delete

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
