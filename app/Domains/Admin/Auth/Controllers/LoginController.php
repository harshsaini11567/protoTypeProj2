<?php

namespace App\Domains\Admin\Auth\Controllers;

use App\Domains\Admin\Auth\Requests\LoginRequest;
use App\Domains\Core\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('Auth::login');
    }

    public function submitLogin(LoginRequest $request){
        $remember_me = !is_null($request->remember_me) ? true : false;

        $credentialsOnly = $request->only('email', 'password');
        if (Auth::attempt($credentialsOnly, $remember_me))
        {
            $user = Auth::user();  
            
            

            if($user->is_host || $user->is_member){ 
                Auth::guard('web')->logout();
                return response()->json([
                    'success' => false,
                    'message' => __('auth.unauthorize')
                ], 400);
            }

            if($user->status != 'active'){
                Auth::guard('web')->logout();
                return response()->json([
                    'success' => false,
                    'message' => trans('messages.account_deactivate')
                ], 400);
            }
            // Flash messages after login
            session()->flash('success', trans('messages.login_success'));

            return response()->json([
                'success' => true,
                'redirect_url' => route('admin.dashboard')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => trans('messages.wrong_credentials')
        ], 400);
    }

    // public function submitLogin(LoginRequest $request)
    // {
    //     $remember_me = !is_null($request->remember_me);

    //     // Fetch user without global scopes
    //     $user = User::withoutGlobalScopes()
    //         ->where('email', $request->email)
    //         ->whereNull('deleted_at')
    //         ->first();

    //     if (!$user || !\Hash::check($request->password, $user->password)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => trans('messages.wrong_credentials'),
    //         ], 400);
    //     }

    //     //  Manually log the user in
    //     Auth::login($user, $remember_me);

    //     // Prevent unauthorized roles (hosts/members)
    //     if ($user->is_host || $user->is_member) {
    //         Auth::logout();
    //         return response()->json([
    //             'success' => false,
    //             'message' => __('auth.unauthorize'),
    //         ], 400);
    //     }

    //     // Check user status
    //     if ($user->status !== 'active') {
    //         Auth::logout();
    //         return response()->json([
    //             'success' => false,
    //             'message' => trans('messages.account_deactivate'),
    //         ], 400);
    //     }

    //     // Flash success message
    //     session()->flash('success', trans('messages.login_success'));

    //     return response()->json([
    //         'success' => true,
    //         'redirect_url' => route('admin.dashboard'),
    //     ]);
    // }


    public function logout()
    {
        Auth::guard('web')->logout();
        return response()->json([
            'success' => true,
            'redirect_url' => route('login'),
        ]);
    }
}
