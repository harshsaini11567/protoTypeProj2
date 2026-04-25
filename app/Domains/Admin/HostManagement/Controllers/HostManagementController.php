<?php

namespace App\Domains\Admin\HostManagement\Controllers;

use App\Domains\Admin\HostManagement\DataTables\HostManagementDataTable;
use App\Domains\Core\User\Models\User;
use App\Domains\Admin\HostManagement\Requests\UpdateRequest;
use App\Domains\Core\Role\Models\Role;
use App\Domains\Core\VenueType\Models\VenueType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use carbon\carbon;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;


class HostManagementController extends Controller
{
    public function index(HostManagementDataTable $dataTable)
    {
        abort_if(Gate::denies('host_management_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('HostManagement::index');
        } catch (\Exception $e) {
            return abort(500);
        }
    }

    public function show(Request $request, string $id)
    {
        abort_if(Gate::denies('host_management_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            try {
                $user = User::withoutGlobalScopes()->whereNull('deleted_at')->whereUuid($id)->with('uploads')->firstOrFail();
                $imageUrl = null;
                $upload = $user->uploads?->where('type', 'user_profile')->first();

                if ($upload) {
                    $imageUrl = $upload->file_url ?: asset('storage/' . $upload->file_path);
                }

                $user->image_url = $imageUrl;
                $viewHTML = view('HostManagement::show', compact('user'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('host_management_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $user = User::whereUuid($id)->with('uploads')->firstOrFail();

            $imageUrl = null;
            $upload = $user->uploads?->where('type', 'user_profile')->first();

            if ($upload) {
                $imageUrl = $upload->file_url ?: asset('storage/' . $upload->file_path);
            }

            $user->image_url = $imageUrl;

            $venueTypes = VenueType::all();
            $viewHTML = view('HostManagement::edit', compact('user', 'venueTypes'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('host_management_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $user = User::whereUuid($id)->firstOrFail();
            // $input = $request->only(
            //     'name',
            //     'email',
            //     'contact_number',
            //     'instagram_handle',
            //     'tiktok',
            //     'venue_name',
            //     'venue_type',
            //     'venue_description',
            // );
            $input = $request->only(
                'name',
                'email',
                'contact_number',
                'venue_name',
                'venue_type',
                'venue_description',
            );
            $input['instagram_handle'] = normalize_social_handle($request->instagram_handle);
            $input['tiktok']           = normalize_social_handle($request->tiktok);

            $user->update($input);

            $hostRoleId = Role::where('name', 'host')->first()->id;
            $user->roles()->sync([$hostRoleId]);

            $uploadType = 'user_profile';
            $existingUpload = $user->uploads()->where('type', $uploadType)->first();

            if ($request->hasFile('upload_image')) {
                $file = $request->file('upload_image');
                $path = 'uploads/users';

                if ($existingUpload && !empty($existingUpload->file_path)) {
                    $oldFilePath = public_path($existingUpload->file_path);
                    if (file_exists($oldFilePath)) {
                        @unlink($oldFilePath);
                    }
                    $existingUpload->delete();
                }

                uploadImage($user, $file, $path, $uploadType, 'save');
            } else {
                if ($existingUpload && !empty($existingUpload->file_path)) {
                    $oldFilePath = public_path($existingUpload->file_path);
                    if (file_exists($oldFilePath)) {
                        @unlink($oldFilePath);
                    }
                    $existingUpload->delete();
                }
            }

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
        abort_if(Gate::denies('host_management_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $user = User::whereUuid($id)->firstOrFail();
            DB::beginTransaction();
            try {
                if ($user->profile_image_url) {
                    $uploadImageId = $user->profileImage->id;
                    deleteFile($uploadImageId);
                }
                $user->roles()->sync([]);
                $user->delete();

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

    public function changeStatus(Request $request)
    {
        abort_if(Gate::denies('host_management_status'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id' => ['required', 'exists:users,uuid'],
            ]);

            if (!$validator->passes()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->getMessageBag()->toArray(),
                    'message' => 'Error Occurred!',
                ], 400);
            }

            DB::beginTransaction();
            try {
                $user = User::where('uuid', $request->id)->first();

                if ($user->status === 'inactive') {
                    $user->update([
                        'status' => 'active',
                    ]);
                } else {
                    $user->update([
                        'status' => 'inactive',
                    ]);
                }

                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => trans('cruds.host_management.title_singular') . ' ' . trans('messages.crud.status_update'),
                ]);
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }
    }



    public function changePassword(Request $request, $id)
    {
        abort_if(Gate::denies('host_management_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $viewHTML = view('HostManagement::partials.change-password', compact('id'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function changePasswordSubmit(Request $request, $id)
    {
        abort_if(Gate::denies('host_management_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'
            ],
        ], [
            'password.regex' => trans('validation.password.regex', ["attribute" => strtolower(trans('global.login_password'))])
        ]);

        if ($request->ajax()) {
            $user = User::whereUuid($id)->firstOrFail();
            DB::beginTransaction();
            try {
                $user->update(['password' => Hash::make($request->password)]);
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => trans('messages.password_updated_successfully'),
                ]);
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function isHostApproved(Request $request)
    {
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id'     => [
                    'required',
                    'exists:users,uuid',
                ],
            ]);
            if (!$validator->passes()) {
                return response()->json(['success' => false, 'errors' => $validator->getMessageBag()->toArray(), 'message' => 'Error Occured!'], 400);
            } else {
                DB::beginTransaction();
                try {
                    $user = User::withoutGlobalScopes()->whereNull('deleted_at')->where('uuid', $request->id)->first();

                    if ($request->isApproved == 1) {
                        $user->update(['approval_status' => $request->isApproved, 'status' => 'active']);

                        sendUserNotification(
                            $user->id,
                            'login_approved_title',
                            'login_approved_body',
                            'approved',
                            null,
                            true,
                            ['host' => $user->name],
                        );
                    } else if ($request->isApproved == 2) {
                        $user->update(['approval_status' => $request->isApproved, 'status' => 'inactive']);

                        // Notification + Email
                        sendUserNotification(
                            $user->id,
                            'login_rejected_title',
                            'login_rejected_body',
                            'rejected',
                            null,
                            true,
                            ['host' => $user->name],
                        );
                    }
                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.host_management.title_singular') . ' ' . trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400);
                }
            }
        }
    }

    public function exportHostManagementCsv(Request $request)
    {
        // Ensure only authorized users can export (GDPR: Access Control)
        abort_if(Gate::denies('host_management_csv'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // Fetch hosts with required role + without Scopes
        $hosts = User::withoutGlobalScopes()
            ->whereNull('deleted_at')
            ->whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.host'));
            })
            ->get();


        // GDPR: Log Export for Audit
        activity()
            ->performedOn(new User)
            ->causedBy(auth()->user())
            ->withProperties(['export_type' => 'host_csv'])
            ->log('Host Management CSV Exported');

        $filename = 'Host_Management_' . str_replace([',', ' ', ':'], ['', '_', '-'], now()->format(config('constant.date_format.date_time'))) . '.csv';

        // Download the CSV file
        return response()->streamDownload(function () use ($hosts) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM (Excel Compatibility)
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // ===== TOP SUMMARY =====
            fputcsv($handle, ['Total Hosts', $hosts->count()]);

            // Blank Row
            fputcsv($handle, ['']);

            // ===== HEADER ROW =====
            fputcsv($handle, [
                'S.No',
                'Name',
                'Contact Number (Masked)',
                'Email (Masked)',
                'Status',
                'Approval Status',
                'Created Date',
            ]);

            // ===== DATA ROWS =====
            foreach ($hosts as $index => $row) {

                // Masking for GDPR compliance
                $maskedPhone = $row->contact_number
                    ? substr($row->contact_number, 0, 4) . str_repeat('*', 4) . substr($row->contact_number, -2)
                    : '-';

                $maskedEmail = $row->email
                    ? substr($row->email, 0, 2) . '****@' . substr(strrchr($row->email, "@"), 1)
                    : '-';

                fputcsv($handle, [
                    $index + 1,
                    ucwords($row->name),
                    $maskedPhone,
                    $maskedEmail,
                    $row->status === 'active' ? 'Active' : 'Inactive',
                    $row->approval_status == 1
                        ? 'Approved'
                        : ($row->approval_status == 2 ? 'Rejected' : 'Pending'),
                    Carbon::parse($row->created_at)
                        ->format(config('constant.date_format.date_time')),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
