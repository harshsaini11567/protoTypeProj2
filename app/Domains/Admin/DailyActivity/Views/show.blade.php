<div class="modal fade show common_modal" id="ViewActivity" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    View Daily Activity
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>

                                {{-- User --}}
                                <tr>
                                    <th style="width:150px;">User</th>
                                    <td>{{ $activity->user->name ?? 'N/A' }}</td>
                                </tr>

                                {{-- Project --}}
                                <tr>
                                    <th>Project</th>
                                    <td>
                                        @if($activity->project)
                                            @if(strtolower($activity->project->name) === 'other')
                                                Other ({{ $activity->other_description ?? 'N/A' }})
                                            @else
                                                {{ $activity->project->name }}
                                            @endif
                                        @else
                                            {{ $activity->other_description ?? 'N/A' }}
                                        @endif
                                    </td>
                                </tr>

                                {{-- Report Date --}}
                                <tr>
                                    <th>Report Date</th>
                                    <td>
                                        {{ $activity->report_date 
                                            ? \Carbon\Carbon::parse($activity->report_date)->format('d-M-Y') 
                                            : 'N/A' 
                                        }}
                                    </td>
                                </tr>

                                {{-- Work Hours --}}
                                <tr>
                                    <th>Work Hours</th>
                                    <td>
                                        @php
                                            $hours = floor($activity->work_hours);
                                            $minutes = ($activity->work_hours - $hours) * 60;
                                        @endphp
                                        {{ sprintf('%02d:%02d', $hours, $minutes) }}
                                    </td>
                                </tr>

                                {{-- Created At --}}
                                <tr>
                                    <th>Created At</th>
                                    <td>
                                        {{ $activity->created_at 
                                            ? $activity->created_at->format(config('constant.date_format.date_time')) 
                                            : 'N/A' 
                                        }}
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>