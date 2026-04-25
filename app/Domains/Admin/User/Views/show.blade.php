<div class="modal fade show common_modal" id="ViewUser" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" >
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.user.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;"> @lang('cruds.user.fields.name') </th>
                                    <td> {{ $user->name ?? 'N/A' }} </td>
                                </tr>
                                {{-- <tr>
                                    <th style="width:150px;"> @lang('cruds.user.fields.username') </th>
                                    <td> {{ $user->username ?? 'N/A' }} </td>
                                </tr> --}}
                                <tr>
                                    <th> @lang('cruds.user.fields.email') </th>
                                    <td> {{ $user->email ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.user.fields.contact_number') </th>
                                    <td> {{ $user->contact_number ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.user.fields.role') </th>
                                    <td> {{ $user->roles[0]->name ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.user.fields.status') </th>
                                    <td> {{ $user->status ? config('constant.status')[$user->status] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.user.fields.created_at') </th>
                                    <td> {{ $user->created_at->format(config('constant.date_format.date_time')) }} </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
