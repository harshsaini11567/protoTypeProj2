<?php

namespace App\Domains\Admin\Project\Controllers;

use App\Domains\Admin\Project\DataTables\ProjectDataTable;
use App\Domains\Core\User\Models\User;
use App\Domains\Admin\User\Requests\StoreRequest;
use App\Domains\Admin\User\Requests\UpdateRequest;
use App\Domains\Core\Role\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Domains\Core\Project\Models\Project;
use App\Domains\Core\Upload\Models\Uploads;
use App\Domains\Core\DailyActivity\Models\DailyActivity;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class ProjectController extends Controller
{
    public function index(ProjectDataTable $dataTable)
    {
        return $dataTable->render('Project::index');
    }

    public function create()
    {
        $html = view('Project::create')->render();

        return response()->json([
            'success' => true,
            'htmlView' => $html
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:projects,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            Project::create([
                'uuid' => Str::uuid(),
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Project created successfully'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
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

        $html = view('Project::edit', compact('project'))->render();

        return response()->json([
            'success' => true,
            'htmlView' => $html
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:projects,name,' . $project->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $project->update([
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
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

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
            ], 400);
        }
    }


    /**
     * Delete record
     */
    // public function destroy($uuid)
    // {
    //     abort_if(Gate::denies('daily_activity_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    //     DB::beginTransaction();

    //     try {
    //         $activity = DailyActivity::where('uuid', $uuid)->firstOrFail();
    //         $activity->delete();

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Daily activity deleted successfully',
    //         ]);

    //     } catch (\Throwable $th) {
    //         DB::rollBack();

    //         return response()->json([
    //             'success' => false,
    //             'error' => $th->getMessage()
    //         ], 400);
    //     }
    // }

    // public function changeStatus(Request $request){
    //     abort_if(Gate::denies('user_status'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    //     if ($request->ajax()) {
    //         $validator = Validator::make($request->all(), [
    //             'id'     => [
    //                 'required',
    //                 'exists:users,uuid',
    //             ],
    //         ]);
    //         if (!$validator->passes()) {
    //             return response()->json(['success'=>false,'errors'=>$validator->getMessageBag()->toArray(),'message'=>'Error Occured!'],400);
    //         }else{
    //             DB::beginTransaction();
    //             try{
    //                 $user = User::where('uuid', $request->id)->first();
    //                 if($user->status == 'inactive'){
    //                     $status = 'active';
    //                 } else {
    //                     $status = 'inactive';
    //                 }
    //                 $user->update(['status' => $status]);

    //                 DB::commit();
    //                 $response = [
    //                     'status'    => 'true',
    //                     'message'   => trans('cruds.user.title_singular').' '.trans('messages.crud.status_update'),
    //                 ];
    //                 return response()->json($response);
    //             } catch (\Throwable $th) {
    //                 DB::rollBack();
    //                 return response()->json(['success' => false,  'error' => $th->getmessage()], 400 );
    //             }
    //         }
    //     }
    // }

    // public function changePassword(Request $request, $id)
    // {
    //     abort_if(Gate::denies('user_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    //     try {
    //         $viewHTML = view('User::partials.change-password', compact('id'))->render();
    //         return response()->json(['success' => true, 'htmlView' => $viewHTML]);
    //     } catch (\Throwable $th) {
    //         return response()->json(['success' => false, 'error' => $th->getmessage()], 400 );
    //     }
    // }

    // public function changePasswordSubmit(Request $request, $id){
    //     abort_if(Gate::denies('user_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    //     $request->validate([
    //         'password'  => ['required', 'string', 'min:8','confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'],
    //     ], [
    //         'password.regex' => trans('validation.password.regex', ["attribute" => strtolower(trans('global.login_password'))])
    //     ]);        
    //     if ($request->ajax()) {
    //         $user = User::where('uuid', $id)->first();
    //         DB::beginTransaction();
    //         try {
    //             $input = $request->only('password');

    //             $input['password'] = Hash::make($request->password);

    //             $user->update($input);
                
    //             DB::commit();
    //             $response = [
    //                 'success'    => true,
    //                 'message'    => trans('messages.password_updated_successfully'),
    //             ];
    //             return response()->json($response);
    //         } catch (\Throwable $th) {
    //             DB::rollBack();
    //             return response()->json(['success' => false, 'error' => $th->getMessage()], 400 );
    //         }
    //     }
    //     return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400 );
    // }
}
