<?php

namespace App\Domains\Admin\Category\Controllers;

use App\Domains\Admin\Category\DataTables\CategoryDataTable;
use App\Domains\Core\Category\Models\Category;
use App\Domains\Admin\Category\Requests\StoreRequest;
use App\Domains\Admin\Category\Requests\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(CategoryDataTable $dataTable)
    {
        abort_if(Gate::denies('category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Category::category.index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function create(Request $request)
    {
        abort_if(Gate::denies('category_create'), 403);

        try {

            $parentCategories = Category::whereNull('parent_id')
                ->orderBy('name')
                ->get();

            $viewHTML = view('Category::category.create', compact('parentCategories'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);

        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {

            Category::create([
                'uuid' => Str::uuid(),
                'name' => $request->name,
                'parent_id' => $request->parent_id ?? null,
                'created_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Category created successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if ($request->ajax()) {
            try {
                $category = Category::where('uuid', $id)->firstOrFail();
                $viewHTML = view('Category::category.show', compact('category'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('category_edit'), 403);

        try {

            $category = Category::where('uuid', $id)->firstOrFail();

            $parentCategories = Category::whereNull('parent_id')
                ->where('id', '!=', $category->id)
                ->orderBy('name')
                ->get();

            $viewHTML = view('Category::category.edit', compact('category', 'parentCategories'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);

        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $category = Category::where('uuid', $id)->firstOrFail();

            $category->update([
                'name' => $request->name,
                'parent_id' => $request->parent_id ?? null,
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $category = Category::where('uuid', $id)->firstOrFail();

                // if($category->events()->count() > 0){
                //     return response()->json(['success' => false, 'error' => trans('messages.event_category.has_event_error')], 400);
                // }
                
                // if($category->eventOffers()->count() > 0){
                //     return response()->json(['success' => false, 'error' => trans('messages.event_category.has_event_rule_error')], 400);
                // }
                
                // if($category->eventRules()->count() > 0){
                //     return response()->json(['success' => false, 'error' => trans('messages.event_category.has_event_offer_error')], 400);                    
                // }

                $category->deleted_by = auth('web')->id();
                $category->save();
                $category->delete(); 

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
