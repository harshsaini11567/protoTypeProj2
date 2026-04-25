<div class="modal fade show common_modal" id="ViewProject" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    View Project
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>

                                {{-- Project Name --}}
                                <tr>
                                    <th style="width:150px;">Project Name</th>
                                    <td>{{ $project->name ?? 'N/A' }}</td>
                                </tr>

                                {{-- Description --}}
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $project->description ?? 'N/A' }}</td>
                                </tr>

                                {{-- Status --}}
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge {{ $project->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $project->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>

                                {{-- Created At --}}
                                <tr>
                                    <th>Created At</th>
                                    <td>
                                        {{ $project->created_at 
                                            ? $project->created_at->format(config('constant.date_format.date_time')) 
                                            : 'N/A' 
                                        }}
                                    </td>
                                </tr>

                                {{-- Updated At --}}
                                <tr>
                                    <th>Updated At</th>
                                    <td>
                                        {{ $project->updated_at 
                                            ? $project->updated_at->format(config('constant.date_format.date_time')) 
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