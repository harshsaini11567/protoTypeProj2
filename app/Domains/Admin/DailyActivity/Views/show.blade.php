<div class="modal fade show common_modal" id="ViewActivity" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-xl">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h4 class="modal-title">View Daily Activity</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body px-24px pb-32px">
                <div class="card-body">

                    <!-- BASIC INFO -->
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>

                                <tr>
                                    <th width="200">User</th>
                                    <td>{{ $activity->user->name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>Project</th>
                                    <td>{{ $activity->project->title ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>Report Date</th>
                                    <td>
                                        {{ optional($activity->report_date)->format('d-M-Y') ?? 'N/A' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Total Hours</th>
                                    <td>{{ formatHours($activity->total_hours ?? 0) }}</td>
                                </tr>

                                <tr>
                                    <th>Created At</th>
                                    <td>
                                        {{ optional($activity->created_at)->format('d-M-Y h:i A') ?? 'N/A' }}
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <!-- LOGS BY CATEGORY -->
                    @if($activity->logs->count())
                        <div class="mt-4">

                            @foreach($activity->logs->groupBy('category_id') as $categoryId => $logs)

                                <div class="show_daily_report">

                                    <!-- CATEGORY TITLE -->
                                    <h5 class="daily_report_title">
                                        {{ optional($logs->first()->category)->name ?? 'Uncategorized' }}
                                    </h5>

                                    <div class="daily_report_body">

                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Task Name</th>
                                                    <th width="120">Hours</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($logs as $log)
                                                    <tr>
                                                        <td>{{ $log->task_name ?? 'N/A' }}</td>
                                                        <td>{{ formatHours($log->hours ?? 0) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>Total</th>
                                                    <th>{{ formatHours($logs->sum('hours')) }}</th>
                                                </tr>
                                            </tfoot>

                                        </table>

                                    </div>
                                </div>

                            @endforeach

                        </div>
                    @else
                        <p class="mt-3 text-muted">No logs found.</p>
                    @endif

                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>