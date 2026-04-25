<?php

namespace App\Domains\Admin\DailyActivity\Controllers;

use App\Domains\Admin\DailyActivity\DataTables\DailyActivityDataTable;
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

class DailyActivityController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(DailyActivityDataTable $dataTable)
    {
        // abort_if(Gate::denies('daily_activity_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $projects = Project::where('status', 'active')->get();

            return $dataTable->render('DailyActivity::index', compact('projects'));
            
        } catch (\Exception $e) {
            // dd($e);
            report($e);
            return abort(500);
        }
    }


public function create()
{
    abort_if(Gate::denies('daily_activity_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    try {
        $users = User::pluck('name', 'id');
        $projects = Project::where('status', 'active')->get();

        $viewHTML = view('DailyActivity::create', compact('users', 'projects'))->render();

        return response()->json([
            'success' => true,
            'htmlView' => $viewHTML
        ]);

    } catch (\Throwable $th) {
        return response()->json([
            'success' => false,
            'error' => $th->getMessage()
        ], 400);
    }
}

    /**
     * Store data
     */
    public function store(Request $request)
    {
        abort_if(Gate::denies('daily_activity_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            // 'user_id' => 'required|exists:users,id',
            'project_id' => 'nullable|exists:projects,id',
            'report_date' => 'required|date',
            'work_hours' => 'required|numeric|max:24',
        ]);

        DB::beginTransaction();

        try {
            DailyActivity::create([
                'uuid' => Str::uuid(),
                // 'user_id' => $request->user_id,
                'user_id' => Auth::id(),
                'project_id' => $request->project_id,
                'other_description' => $request->other_description,
                'report_date' => $request->report_date,
                'work_hours' => $request->work_hours,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Daily activity added successfully',
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
            ], 400);
        }
    }

    /**
     * Show single record
     */
    public function show($uuid)
    {
        abort_if(Gate::denies('daily_activity_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $activity = DailyActivity::with(['user','project'])
                ->where('uuid', $uuid)
                ->firstOrFail();

            $viewHTML = view('DailyActivity::show', compact('activity'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
            ], 400);
        }
    }

    /**
     * Edit form
     */
    public function edit($uuid)
    {
        abort_if(Gate::denies('daily_activity_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $activity = DailyActivity::where('uuid', $uuid)->firstOrFail();
            $users = User::pluck('name', 'id');
            $projects = Project::where('status', 'active')->get();

              $html = view('DailyActivity::edit', compact('activity', 'users', 'projects'))->render();

        return response()->json([
            'success' => true,
            'htmlView' => $html
        ]);

        } catch (\Throwable $th) {
            return abort(404);
        }
    }

    /**
     * Update record
     */
    public function update(Request $request, $uuid)
    {
        abort_if(Gate::denies('daily_activity_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'project_id' => 'nullable|exists:projects,id',
            'report_date' => 'required|date',
            'work_hours' => 'required|numeric|max:24',
        ]);

        DB::beginTransaction();

        try {
            $activity = DailyActivity::where('uuid', $uuid)->firstOrFail();

            $activity->update([
                'user_id' => $request->user_id,
                'project_id' => $request->project_id,
                'other_description' => $request->other_description,
                'report_date' => $request->report_date,
                'work_hours' => $request->work_hours,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Daily activity updated successfully',
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
            ], 400);
        }
    }

    /**
     * Delete record
     */
    public function destroy($uuid)
    {
        abort_if(Gate::denies('daily_activity_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();

        try {
            $activity = DailyActivity::where('uuid', $uuid)->firstOrFail();
            $activity->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Daily activity deleted successfully',
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $th->getMessage()
            ], 400);
        }
    }

    public function changeStatus(Request $request){
        abort_if(Gate::denies('user_status'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id'     => [
                    'required',
                    'exists:users,uuid',
                ],
            ]);
            if (!$validator->passes()) {
                return response()->json(['success'=>false,'errors'=>$validator->getMessageBag()->toArray(),'message'=>'Error Occured!'],400);
            }else{
                DB::beginTransaction();
                try{
                    $user = User::where('uuid', $request->id)->first();
                    if($user->status == 'inactive'){
                        $status = 'active';
                    } else {
                        $status = 'inactive';
                    }
                    $user->update(['status' => $status]);

                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.user.title_singular').' '.trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Throwable $th) {
                    DB::rollBack();
                    return response()->json(['success' => false,  'error' => $th->getmessage()], 400 );
                }
            }
        }
    }

    public function changePassword(Request $request, $id)
    {
        abort_if(Gate::denies('user_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $viewHTML = view('User::partials.change-password', compact('id'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getmessage()], 400 );
        }
    }

    public function changePasswordSubmit(Request $request, $id){
        abort_if(Gate::denies('user_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'password'  => ['required', 'string', 'min:8','confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'],
        ], [
            'password.regex' => trans('validation.password.regex', ["attribute" => strtolower(trans('global.login_password'))])
        ]);        
        if ($request->ajax()) {
            $user = User::where('uuid', $id)->first();
            DB::beginTransaction();
            try {
                $input = $request->only('password');

                $input['password'] = Hash::make($request->password);

                $user->update($input);
                
                DB::commit();
                $response = [
                    'success'    => true,
                    'message'    => trans('messages.password_updated_successfully'),
                ];
                return response()->json($response);
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400 );
            }
        }
        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400 );
    }
}
