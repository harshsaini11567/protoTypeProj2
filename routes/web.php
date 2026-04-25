<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});


/* Route::middleware(['PreventBackHistory', 'guest'])->group(function () {
    require base_path('app/Domains/Admin/Auth/Routes/auth.php');
}); */

// Auth Routes
require base_path('app/Domains/Admin/Auth/Routes/auth.php');

Route::middleware(['auth', 'PreventBackHistory'])
->group(function () {
    require base_path('app/Domains/Admin/Dashboard/Routes/dashboard.php');
    require base_path('app/Domains/Admin/DailyActivity/Routes/daily_activity.php');
    require base_path('app/Domains/Admin/Project/Routes/project.php');
    
    require base_path('app/Domains/Admin/Setting/Routes/setting.php');
    require base_path('app/Domains/Admin/Role/Routes/role.php');
    require base_path('app/Domains/Admin/User/Routes/user.php');
    require base_path('app/Domains/Admin/SubscriptionPlan/Routes/subscriptionPlans.php');
    require base_path('app/Domains/Admin/Subscription/Routes/subscription.php');
    require base_path('app/Domains/Admin/Transaction/Routes/transaction.php');
    require base_path('app/Domains/Admin/Category/Routes/category.php');
    require base_path('app/Domains/Admin/VenueType/Routes/venueType.php');
    require base_path('app/Domains/Admin/HostManagement/Routes/hostManagement.php');
    require base_path('app/Domains/Admin/MemberManagement/Routes/memberManagement.php');
});