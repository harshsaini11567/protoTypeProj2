<?php

namespace App\Providers;

use App\Domains\Admin\Master\Layouts\Components\SidebarMenu;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Components
        Blade::component('sidebar-menu', SidebarMenu::class);


        // Admin layout and partials blade files
        View::addNamespace('Layouts', base_path('app/Domains/Admin/Master/Layouts'));
        View::addNamespace('Components', base_path('app/Domains/Admin/Master/Layouts/Components/Views'));
        View::addNamespace('Auth', base_path('app/Domains/Admin/Auth/Views'));

        View::addNamespace('Dashboard', base_path('app/Domains/Admin/Dashboard/Views'));
        // View::addNamespace('DailyActivity', base_path('app/Domains/Admin/DailyActivity/Views'));
        // View::addNamespace('Project', base_path('app/Domains/Admin/Project/Views'));
        View::addNamespace('Setting', base_path('app/Domains/Admin/Setting/Views'));
        View::addNamespace('Role', base_path('app/Domains/Admin/Role/Views'));
        View::addNamespace('User', base_path('app/Domains/Admin/User/Views'));
        View::addNamespace('SubscriptionPlan', base_path('app/Domains/Admin/SubscriptionPlan/Views'));
        View::addNamespace('Subscription', base_path('app/Domains/Admin/Subscription/Views'));
        View::addNamespace('Transaction', base_path('app/Domains/Admin/Transaction/Views'));
        // View::addNamespace('Category', base_path('app/Domains/Admin/Category/Views'));
        // View::addNamespace('VenueType', base_path('app/Domains/Admin/VenueType/Views'));
        // View::addNamespace('HostManagement', base_path('app/Domains/Admin/HostManagement/Views'));
        // View::addNamespace('MemberManagement', base_path('app/Domains/Admin/MemberManagement/Views'));
    }
}
