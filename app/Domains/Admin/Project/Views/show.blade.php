<div class="modal fade show common_modal" id="ViewProject" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">View Project</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>

                                {{-- TITLE --}}
                                <tr>
                                    <th>Project Title</th>
                                    <td>{{ $project->title ?? 'N/A' }}</td>
                                </tr>

                                {{-- CLIENT --}}
                                <tr>
                                    <th>Client</th>
                                    <td>{{ $project->client ?? 'N/A' }}</td>
                                </tr>

                                {{-- TYPE --}}
                                <tr>
                                    <th>Type</th>
                                    <td>
                                        @if($project->type == 'web')
                                            Web App
                                        @elseif($project->type == 'mobile')
                                            Mobile App
                                        @elseif($project->type == 'both')
                                            Web + Mobile
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>

                                {{-- TECH STACK --}}
                                <tr>
                                    <th>Tech Stack</th>
                                    <td>
                                        @if(!empty($project->tech_stack))
                                            @foreach((array) $project->tech_stack as $tech)
                                                <span class="badge bg-secondary me-1">{{ $tech }}</span>
                                            @endforeach
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>

                                {{-- PRE SALES --}}
                                <tr>
                                    <th>Pre Sales Person</th>
                                    <td>{{ $project->preSalesPerson->name ?? 'N/A' }}</td>
                                </tr>

                                {{-- POST SALES --}}
                                <tr>
                                    <th>Post Sales Person</th>
                                    <td>{{ $project->postSalesPerson->name ?? 'N/A' }}</td>
                                </tr>

                                {{-- DURATION --}}
                                <tr>
                                    <th>Duration</th>
                                    <td>
                                        {{ $project->duration_value ?? '0' }}
                                        {{ ucfirst($project->duration_type ?? '') }}
                                    </td>
                                </tr>

                                {{-- AWARD DATE --}}
                                <tr>
                                    <th>Award Date</th>
                                    <td>{{ $project->award_date ?? 'N/A' }}</td>
                                </tr>

                                {{-- DELIVERY DATE --}}
                                <tr>
                                    <th>Estimated Delivery Date</th>
                                    <td>{{ $project->estimated_delivery_date ?? 'N/A' }}</td>
                                </tr>

                                {{-- DESCRIPTION --}}
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $project->description ?? 'N/A' }}</td>
                                </tr>

                                {{-- CREATED AT --}}
                                <tr>
                                    <th>Created At</th>
                                    <td>
                                        {{ $project->created_at
                                            ? $project->created_at->format(config('constant.date_format.date_time'))
                                            : 'N/A' }}
                                    </td>
                                </tr>

                                {{-- UPDATED AT --}}
                                <tr>
                                    <th>Updated At</th>
                                    <td>
                                        {{ $project->updated_at
                                            ? $project->updated_at->format(config('constant.date_format.date_time'))
                                            : 'N/A' }}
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