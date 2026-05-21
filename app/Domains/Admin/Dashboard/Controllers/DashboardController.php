<?php

namespace App\Domains\Admin\Dashboard\Controllers;

use App\Domains\Core\User\Models\User;
use App\Domains\Core\Event\Models\Event;
use App\Domains\Core\Event\Models\EventMember;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // $hostCount = User::withoutGlobalScopes()->whereHas('roles', function($q) {
        //     $q->whereIn('id', [config('constant.roles.host')]);
        // })->count();

        // $memberCount = User::withoutGlobalScopes()->whereHas('roles', function($q) {
        //     $q->whereIn('id', [config('constant.roles.member')]);
        // })->count();

        // $activeEventCount = Event::where('event_date_time', '<=', now())
        //     ->where('event_end_date_time', '>=', now())->count();

        
        // $upcomingEventsQuery = Event::where('event_date_time', '>=', now());
        // $rsvpsAcceptedCount = EventMember::whereIn('event_id', $upcomingEventsQuery->pluck('id'))
        //     ->whereIn('status', ['accepted', 'denied'])
        //     ->count();

        // $retentionCount = EventMember::where('status', 'accepted')
        //     ->where('is_event_attended', 1)
        //     ->select('member_id', DB::raw('COUNT(*) as total'))
        //     ->groupBy('member_id')
        //     ->having('total', '>', 1)
        //     ->count();

        $dummyData = [
            'hostCount' => 10,
            'memberCount' => 50,
            'activeEventCount' => 5,
            'rsvpsAcceptedCount' => 20,
            'retentionCount' => 8,
        ];

          $hostCount = $dummyData['hostCount'];
          $memberCount = $dummyData['memberCount'];
          $activeEventCount = $dummyData['activeEventCount'];           
            $rsvpsAcceptedCount = $dummyData['rsvpsAcceptedCount'];
            $retentionCount = $dummyData['retentionCount'];
            

        return view('Dashboard::index',compact('hostCount', 'memberCount','activeEventCount','rsvpsAcceptedCount','retentionCount'));
    }
}
