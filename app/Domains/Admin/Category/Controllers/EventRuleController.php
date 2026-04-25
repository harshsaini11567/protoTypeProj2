<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\EventRuleDataTable;
use App\Domains\Core\Category\Models\Category;
use App\Domains\Core\Category\Models\EventRule;
use App\Domains\Admin\Category\Requests\EventRule\StoreRequest;
use App\Domains\Admin\Category\Requests\EventRule\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventRuleController extends Controller
{
    private $categories = null;

    public function __construct()
    {        
        $this->categories = Category::select('id', 'uuid', 'name')->get();
    }

    public function index(EventRuleDataTable $dataTable)
    {
        abort_if(Gate::denies('event_rule_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Category::event_rule.index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function create(Request $request)
    {
        abort_if(Gate::denies('event_rule_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $viewHTML = view('Category::event_rule.create', ['categories' => $this->categories])->render();

            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('event_rule_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $inputs = $request->only(['name', 'category_id']);
            if(!empty($inputs['category_id'])){
                $category = Category::where('uuid', $inputs['category_id'])->first();
                $inputs['category_id'] = $category->id;
            }

            EventRule::create($inputs);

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
        abort_if(Gate::denies('event_rule_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if ($request->ajax()) {
            try {
                $eventRule = EventRule::where('uuid', $id)->firstOrFail();
                $viewHTML = view('Category::event_rule.show', compact('eventRule'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('event_rule_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $eventRule = EventRule::where('uuid', $id)->firstOrFail();
            $viewHTML = view('Category::event_rule.edit', ['categories' => $this->categories, 'eventRule' => $eventRule ])->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('event_rule_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $eventRule = EventRule::where('uuid', $id)->firstOrFail();

            $inputs = $request->only(['name', 'category_id']);

            if(!empty($inputs['category_id'])){
                $category = Category::where('uuid', $inputs['category_id'])->first();
                $inputs['category_id'] = $category->id;
            }

            $eventRule->update($inputs);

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
        abort_if(Gate::denies('event_rule_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $eventRule = EventRule::where('uuid', $id)->firstOrFail();
                $eventRule->delete(); 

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
