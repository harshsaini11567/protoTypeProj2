<?php

namespace App\Domains\Admin\Auth\Controllers;

use App\Domains\Admin\Auth\Mail\ResetPasswordMail;
use App\Http\Controllers\Controller;
use App\Domains\Core\User\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Services\SendGridService;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    public function index()
    {
        return view('Auth::forgot-password');
    }

    public function sendResetLinkEmail(Request $request, SendGridService $mail)
    {
        $validated = $request->validate(['email' => ['required','email','regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i','exists:users,email,deleted_at,NULL']], getCommonValidationRuleMsgs());

        DB::beginTransaction();
        try{
            $user = User::where('email',$request->email)->first();
            if($user){
                $token = generateRandomString(64);
                $emailId = $request->email;

                $resetPasswordUrl = route('reset.password',['token'=>$token]);
                
                DB::table('password_reset_tokens')
                ->where('email', $emailId)
                ->delete();

                DB::table('password_reset_tokens')->insert([
                    'email' => $emailId,
                    'token' => $token,
                    'created_at' => Carbon::now()
                ]);

                $subject = 'Reset Password Notification';
                Mail::to($emailId)->send(new ResetPasswordMail($user->name, $resetPasswordUrl, $subject));

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => trans('passwords.sent')
                ]);

            }else{
                return response()->json([
                    'success' => false,
                    'message' => trans('messages.invalid_email')
                ], 400);

            }

        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => trans('messages.error_message')
            ], 400);
        }
    }
}
