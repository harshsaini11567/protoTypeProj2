<?php

namespace App\Domains\Admin\MemberManagement\Controllers;

use App\Domains\Admin\MemberManagement\DataTables\MemberManagementDataTable;
use App\Domains\Admin\MemberManagement\DataTables\RsvpMembersDataTable;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Event\Models\EventMember;
use App\Domains\Admin\MemberManagement\Requests\StoreRequest;
use App\Domains\Admin\MemberManagement\Requests\UpdateRequest;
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
use Illuminate\Support\Facades\Storage;
use App\Domains\Core\Upload\Models\Uploads;
use App\Domains\Core\Category\Models\EventLocation;

class MemberManagementController extends Controller
{
    public function index(MemberManagementDataTable $dataTable)
    {
        abort_if(Gate::denies('member_management_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('MemberManagement::index');
        } catch (\Exception $e) {
            return abort(500);
        }
    }

    //  NEW RSVP INDEX
    public function rsvpIndex(RsvpMembersDataTable $dataTable)
    {
        abort_if(Gate::denies('member_management_access'), Response::HTTP_FORBIDDEN);

         try {
            return $dataTable->render('MemberManagement::index');
        } catch (\Exception $e) {
            return abort(500);
        }
    }


    public function show(Request $request, string $id)
    {
        abort_if(Gate::denies('member_management_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            try {
                $user = User::withoutGlobalScopes()->whereNull('deleted_at')->with('uploads','eventLocation')->where('uuid', $id)->first();
                $imageUrl = null;
                // $upload = $user->uploads?->where('type', 'user_profile')->first();

                // if ($upload) {
                //     $imageUrl = $upload->file_url ?: asset('storage/' . $upload->file_path);
                // }

                // $user->image_url = $imageUrl;
                $profileImages = $user->uploads->where('type', 'user_profile')
                ->map(function ($upload) {
                    return [
                        'url' => $upload->file_url ?: asset('storage/' . $upload->file_path),
                        'is_featured' => (bool) $upload->is_featured,
                    ];
                });

            $user->profile_images = $profileImages;

                $viewHTML = view('MemberManagement::show', compact('user'))->render();
                return response()->json(['success' => true, 'htmlView' => $viewHTML]);
            } catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }

        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400);
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('member_management_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            // $user = User::where('uuid', $id)->first();
            $user = User::whereUuid($id)->with('uploads')->firstOrFail();
            $eventLocations = EventLocation::orderBy('name')->get();

            $imageUrl = null;
            $upload = $user->uploads?->where('type', 'user_profile')->first();

            if ($upload) {
                $imageUrl = $upload->file_url ?: asset('storage/' . $upload->file_path);
            }

            $user->image_url = $imageUrl;

            $viewHTML = view('MemberManagement::edit', compact('user','eventLocations'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    
    // public function update(UpdateRequest $request, $uuid)
    // {
    //     // Permission check
    //     abort_if(Gate::denies('member_management_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    //     DB::beginTransaction();

    //     try {

    //         $user = User::where('uuid', $uuid)->firstOrFail();

    //         // 1️⃣ Update basic user info
    //         $user->update($request->only([
    //             'name',
    //             'email',
    //             'contact_number',
    //             'instagram_handle',
    //             'tiktok',

    //             'event_location_id',
    //         ]));

    //         // Ensure user has MEMBER role
    //         $memberRoleId = Role::where('name', 'member')->value('id');
    //         $user->roles()->sync([$memberRoleId]);

    //         DB::transaction(function () use ($request, $user) {

    //             $uploadType = 'user_profile';
    //             $folder = 'uploads/users';

    //             $newUploads = []; // Map new input keys to real DB IDs

    //             // 2️⃣ DELETE old images if requested
    //             if ($request->filled('deleted_image_ids')) {
    //                 $deleteImageIds = explode(',', $request->deleted_image_ids);
    //                 $imagesToDelete = $user->profileImages()->whereIn('id', $deleteImageIds)->get();
    //                 foreach ($imagesToDelete as $image) {
    //                     Storage::disk('public')->delete($image->file_path);
    //                     $image->delete();
    //                 }
    //             }

    //             // 3️⃣ UPLOAD new images
    //             if ($request->hasFile('profile_images')) {
    //                 foreach ($request->file('profile_images') as $index => $file) {
    //                     $upload = uploadImage(
    //                         $user,       // Model
    //                         $file,       // UploadedFile
    //                         $folder,     // Folder
    //                         $uploadType, // Type
    //                         'original',  // File type
    //                         'save'       // Action type
    //                     );

    //                     // Map new_X => real DB ID
    //                     $newUploads["new_{$index}"] = $upload->id;
    //                 }
    //             }

    //             // 4️⃣ SET featured image
    //             if ($request->filled('featured_image_id')) {
    //                 $featuredKey = $request->featured_image_id;

    //                 // Determine numeric ID
    //                 $featuredId = isset($newUploads[$featuredKey])
    //                     ? $newUploads[$featuredKey]   // Newly uploaded image
    //                     : $featuredKey;               // Existing image

    //                 // Reset all images
    //                 $user->profileImages()->update(['is_featured' => 0]);

    //                 // Set selected featured image
    //                 Uploads::where('id', $featuredId)
    //                     ->where('uploadsable_id', $user->id)
    //                     ->update(['is_featured' => 1]);
    //             }

    //         });

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => trans('messages.crud.update_record'),
    //         ], 200);

    //     } catch (\Throwable $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'success' => false,
    //             'error' => $e->getMessage(),
    //         ], 400);
    //     }
    // }

    public function update(UpdateRequest $request, $uuid)
    {
        abort_if(Gate::denies('member_management_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();

        try {

            $user = User::where('uuid', $uuid)->firstOrFail();

            // 1️⃣ Update basic info with normalized social handles
            $input = $request->only([
                'name',
                'email',
                'contact_number',
                'event_location_id',
            ]);

            $input['instagram_handle'] = normalize_social_handle($request->instagram_handle);
            $input['tiktok']           = normalize_social_handle($request->tiktok);

            $user->update($input);

            // Ensure MEMBER role
            $memberRoleId = Role::where('name', 'member')->value('id');
            $user->roles()->sync([$memberRoleId]);

            $uploadType = 'user_profile';
            $folder = 'uploads/users';
            $newUploads = [];

            // 2️⃣ Delete images
            if ($request->filled('deleted_image_ids')) {
                $deleteImageIds = explode(',', $request->deleted_image_ids);
                $imagesToDelete = $user->profileImages()->whereIn('id', $deleteImageIds)->get();

                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete($image->file_path);
                    $image->delete();
                }
            }

            // 3️⃣ Upload new images
            if ($request->hasFile('profile_images')) {
                foreach ($request->file('profile_images') as $index => $file) {
                    $upload = uploadImage(
                        $user,
                        $file,
                        $folder,
                        $uploadType,
                        'original',
                        'save'
                    );

                    $newUploads["new_{$index}"] = $upload->id;
                }
            }

            // 4️⃣ Set featured image
            if ($request->filled('featured_image_id')) {
                $featuredKey = $request->featured_image_id;

                $featuredId = $newUploads[$featuredKey] ?? $featuredKey;

                $user->profileImages()->update(['is_featured' => 0]);

                Uploads::where('id', $featuredId)
                    ->where('uploadsable_id', $user->id)
                    ->update(['is_featured' => 1]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record'),
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }



    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('member_management_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $user = User::where('uuid', $id)->first();

            if (!$user) {
                return response()->json(['success' => false, 'error' => __('messages.user_not_found')], 404);
            }

            DB::beginTransaction();
            try {
                
                EventMember::where('member_id', $user->id)->delete();
                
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
        abort_if(Gate::denies('member_management_status'), Response::HTTP_FORBIDDEN, '403 Forbidden');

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
                    'message' => trans('cruds.member_management.title_singular') . ' ' . trans('messages.crud.status_update'),
                ]);
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
            }
        }
    }



    public function changePassword(Request $request, $id)
    {
        abort_if(Gate::denies('member_management_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $viewHTML = view('MemberManagement::partials.change-password', compact('id'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function changePasswordSubmit(Request $request, $id)
    {
        abort_if(Gate::denies('member_management_change_password'), Response::HTTP_FORBIDDEN, '403 Forbidden');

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
            $user = User::where('uuid', $id)->first();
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

    public function isMemberApproved(Request $request)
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
                            ['member' => $user->name],
                        );
                    } else if ($request->isApproved == 2) {
                        $user->update(['approval_status' => $request->isApproved, 'status' => 'inactive']);

                        sendUserNotification(
                            $user->id,
                            'login_rejected_title',
                            'login_rejected_body',
                            'rejected',
                            null,
                            true,
                            ['member' => $user->name],
                        );
                    }
                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.member_management.title_singular') . ' ' . trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400);
                }
            }
        }
    }

    public function toggleVip($uuid)
    {
        abort_if(Gate::denies('member_management_edit'), Response::HTTP_FORBIDDEN);

        DB::beginTransaction();
        try {
            $user = User::where('uuid', $uuid)->firstOrFail();

            // Toggle VIP status
            if ($user->member_tag === 'vip') {
                $user->update(['member_tag' => 'frequent']);
                $message = 'Member removed from VIP successfully.';
            } else {
                $user->update(['member_tag' => 'vip']);
                $message = 'Member marked as VIP successfully.';
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function exportMemberManagementCsv(Request $request)
    {
        // Ensure only authorized users can export (GDPR: Access Control)
        abort_if(Gate::denies('member_management_csv'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // Fetch hosts with required role + without Scopes
        $query = User::withoutGlobalScopes()
        ->whereNull('deleted_at')
                ->whereHas('roles', function ($q) {
                    $q->where('id', config('constant.roles.member'));
                });

        // GDPR: Log Export for Audit
        activity()
            ->performedOn(new User)
            ->causedBy(auth()->user())
            ->withProperties(['export_type' => 'member_csv'])
            ->log('Member Management CSV Exported');

        $filename = 'Member_Management_' . str_replace([',', ' ', ':'], ['', '_', '-'], now()->format(config('constant.date_format.date_time'))) . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM (Excel Compatibility)
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // ===== TOP SUMMARY =====
            $totalMembers = $query->count();
            fputcsv($handle, ['Total Members', $totalMembers]);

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
            $index = 1;
            foreach ($query->cursor() as $row) {

                // Safe masking for phone
                if ($row->contact_number) {
                    $len = strlen($row->contact_number);
                    $maskedPhone = substr($row->contact_number, 0, min(4, $len))
                        . str_repeat('*', max(0, $len - 6))
                        . substr($row->contact_number, max(0, $len - 2));
                } else {
                    $maskedPhone = '-';
                }

                // Safe masking for email
                if ($row->email && strpos($row->email, '@') !== false) {
                    $parts = explode('@', $row->email);
                    $maskedEmail = substr($parts[0], 0, 2) . '****@' . $parts[1];
                } else {
                    $maskedEmail = '-';
                }

                fputcsv($handle, [
                    $index,
                    ucwords($row->name ?? '-'),
                    $maskedPhone,
                    $maskedEmail,
                    $row->status === 'active' ? 'Active' : 'Inactive',
                    $row->approval_status == 1 ? 'Approved' : ($row->approval_status == 2 ? 'Rejected' : 'Pending'),
                    $row->created_at ? $row->created_at->format(config('constant.date_format.date_time')) : '-',
                ]);

                $index++;
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Cache-Control' => 'no-store',
        ]);
    }
}
