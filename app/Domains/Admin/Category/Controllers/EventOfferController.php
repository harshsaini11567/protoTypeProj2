<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventOfferDataTable;
use App\Domains\Core\Category\Models\Category;
use App\Domains\Core\Category\Models\EventOffer;
use App\Domains\Admin\Category\Requests\EventOffer\StoreRequest;
use App\Domains\Admin\Category\Requests\EventOffer\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventOfferController extends Controller
{
    private $categories = null;

    public function __construct()
    {        
        $this->categories = Category::select('id', 'uuid', 'name')->get();
    }

    public function index(EventOfferDataTable $dataTable)
    {
        abort_if(Gate::denies('event_offer_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Category::event_offer.index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function create(Request $request)
    {
        abort_if(Gate::denies('event_offer_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $viewHTML = view('Category::event_offer.create', ['categories' => $this->categories])->render();

            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('event_offer_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $inputs = $request->only(['name', 'category_id']);
            if(!empty($inputs['category_id'])){
                $category = Category::where('uuid', $inputs['category_id'])->first();
                $inputs['category_id'] = $category->id;
            }

            EventOffer::create($inputs);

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
        abort_if(Gate::denies('event_offer_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if ($request->ajax()) {
            try {
                $eventOffer = EventOffer::where('uuid', $id)->firstOrFail();
                $viewHTML = view('Category::event_offer.show', compact('eventOffer'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('event_offer_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $eventOffer = EventOffer::where('uuid', $id)->firstOrFail();
            $viewHTML = view('Category::event_offer.edit', ['categories' => $this->categories, 'eventOffer' => $eventOffer ])->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('event_offer_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $eventOffer = EventOffer::where('uuid', $id)->firstOrFail();

            $inputs = $request->only(['name', 'category_id']);

            if(!empty($inputs['category_id'])){
                $category = Category::where('uuid', $inputs['category_id'])->first();
                $inputs['category_id'] = $category->id;
            }

            $eventOffer->update($inputs);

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
        abort_if(Gate::denies('event_offer_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $eventOffer = EventOffer::where('uuid', $id)->firstOrFail();
                $eventOffer->delete(); 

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
