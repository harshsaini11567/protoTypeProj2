<?php

namespace App\Domains\Admin\Project\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

use App\Domains\Core\Project\Models\Project;
use App\Domains\Admin\Project\DataTables\ProjectDataTable;
use App\Domains\Core\User\Models\User;

class ProjectController extends Controller
{
    public function index(ProjectDataTable $dataTable)
    {
        return $dataTable->render('Project::index');
    }

    public function create()
    {
        $users = User::select('id', 'name')->get();

        $html = view('Project::create', compact('users'))->render();

        return response()->json([
            'success' => true,
            'htmlView' => $html
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:web,mobile,both',
        ]);

        DB::beginTransaction();
        try {

            Project::create([
                'uuid' => Str::uuid(),

                'title' => $request->title,
                'client' => $request->client,

                'type' => $request->type,

                'pre_sales_person_id' => $request->pre_sales_person_id,
                'post_sales_person_id' => $request->post_sales_person_id,

                'duration_value' => $request->duration_value,
                'duration_type' => $request->duration_type,

                'award_date' => $request->award_date,
                'estimated_delivery_date' => $request->estimated_delivery_date,

                'tech_stack' => $request->tech_stack ?? [],

                'description' => $request->description,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Project created successfully'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function show($uuid)
    {
        $project = Project::where('uuid', $uuid)->firstOrFail();

        $html = view('Project::show', compact('project'))->render();

        return response()->json([
            'success' => true,
            'htmlView' => $html
        ]);
    }

    public function edit($uuid)
    {
        $project = Project::where('uuid', $uuid)->firstOrFail();
        $users = User::select('id', 'name')->get();

        $html = view('Project::edit', compact('project', 'users'))->render();

        return response()->json([
            'success' => true,
            'htmlView' => $html
        ]);
    }

    public function update(Request $request, $uuid)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:web,mobile,both',
        ]);

        DB::beginTransaction();
        try {

            $project = Project::where('uuid', $uuid)->firstOrFail();

            $project->update([
                'title' => $request->title,
                'client' => $request->client,

                'type' => $request->type,

                'pre_sales_person_id' => $request->pre_sales_person_id,
                'post_sales_person_id' => $request->post_sales_person_id,

                'duration_value' => $request->duration_value,
                'duration_type' => $request->duration_type,

                'award_date' => $request->award_date,
                'estimated_delivery_date' => $request->estimated_delivery_date,

                'tech_stack' => $request->tech_stack ?? [],

                'description' => $request->description,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy($uuid)
    {
        try {
            $project = Project::where('uuid', $uuid)->firstOrFail();
            $project->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully'
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }
}