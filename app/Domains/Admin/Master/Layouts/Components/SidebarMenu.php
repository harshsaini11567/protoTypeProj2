<?php

namespace App\Domains\Admin\Master\Layouts\Components;

use Illuminate\View\Component;

class SidebarMenu extends Component
{
    public array $menus;

    public function __construct()
    {
        $this->menus = [
            [
                'title' => trans('cruds.menus.dashboard'),
                'icon' => 'ri-dashboard-line',
                'route' => 'admin.dashboard',
                'active' => request()->is('dashboard'),
                'permission' => null,
            ],
            [
                'title' => trans('cruds.menus.daily_activity'),
                'icon' => 'ri-dashboard-line',
                'route' => 'daily_activity.index',
                'active' => request()->is('dashboard'),
                'permission' => null,
            ],
            [
                'title' => trans('cruds.menus.projects'),
                'icon' => 'ri-dashboard-line',
                'route' => 'project.index',
                'active' => request()->is('dashboard'),
                'permission' => null,
            ],
            // [
            //     'title' => trans('cruds.menus.host_management'),
            //     'icon' => 'ri-user-star-line',
            //     'route' => 'host-management.index',
            //     'active' => request()->routeIs('host-management.*'),
            //     'permission' => 'host_management_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.member_management'),
            //     'icon' => 'ri-user-line',
            //     'route' => 'member-management.index',
            //     'active' => request()->routeIs('member-management.*'),
            //     'permission' => 'member_management_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.event'),
            //     'icon' => 'ri-calendar-event-line',
            //     'route' => 'events.index',
            //     'active' => request()->routeIs('events.*'),
            //     'permission' => 'event_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.venue_type'),
            //     'icon' => 'ri-building-line',
            //     'route' => 'venue-types.index',
            //     'active' => request()->routeIs('venue-types.*'),
            //     'permission' => 'venue_type_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.category'),
            //     'icon' => 'ri-stack-line', 
            //     'route' => 'categories.index',
            //     'active' => request()->routeIs('categories.*'),
            //     'permission' => 'category_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.event_location'),
            //     'icon' => 'ri-map-pin-line', 
            //     'route' => 'event-locations.index',
            //     'active' => request()->routeIs('event-locations.*'),
            //     'permission' => 'event_location_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.event_rule'),
            //     'icon' => 'ri-booklet-line', 
            //     'route' => 'event-rules.index',
            //     'active' => request()->routeIs('event-rules.*'),
            //     'permission' => 'event_rule_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.event_offer'),
            //     'icon' => 'ri-coupon-line', 
            //     'route' => 'event-offers.index',
            //     'active' => request()->routeIs('event-offers.*'),
            //     'permission' => 'event_offer_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.event_content'),
            //     'icon' => 'ri-file-list-3-line', 
            //     'route' => 'event-contents.index',
            //     'active' => request()->routeIs('event-contents.*'),
            //     'permission' => 'event_content_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.event_review'),
            //     'icon' => 'ri-star-line', 
            //     'route' => 'event-reviews.index',
            //     'active' => request()->routeIs('event-reviews.*'),
            //     'permission' => 'event_review_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.subscription_plan'),
            //     'icon' => 'ri-wallet-2-line',
            //     'route' => 'subscription-plans.index',
            //     'active' => request()->routeIs('subscription-plans.*'),
            //     'permission' => 'subscription_plan_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.subscription'),
            //     'icon' => 'ri-vip-crown-line',
            //     'route' => 'subscriptions.index',
            //     'active' => request()->routeIs('subscriptions.*'),
            //     'permission' => 'subscription_access',
            // ],
            // [
            //     'title' => trans('cruds.menus.transaction'),
            //     'icon' => 'ri-money-dollar-circle-line',
            //     'route' => 'transactions.index',
            //     'active' => request()->routeIs('transactions.*'),
            //     'permission' => 'transaction_access',
            // ],
            [
                'title' => trans('cruds.menus.user'),
                'icon' => 'ri-user-settings-line',
                'route' => 'users.index',
                'active' => request()->is('users'),
                'permission' => 'user_access',
            ],
            [
                'title' => trans('cruds.menus.role'),
                'icon' => 'ri-shield-user-line',
                'route' => 'roles.index',
                'active' => request()->routeIs('roles.*'),
                'permission' => 'role_access',
            ],
            [
                'title' => trans('cruds.menus.setting'),
                'icon' => 'ri-settings-4-line',
                'route' => 'settings.index',
                'active' => request()->routeIs('settings.*'),
                'permission' => 'setting_access',
            ],
        ];
    }

    public function render()
    {
        return view('Components::sidebar-menu');
    }
}
