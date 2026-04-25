<div class="modal fade show common_modal" id="ViewRole" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" >
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">{{ $role->name ?? 'N/A' }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-24px pb-32px">
                <div class="table-responsive common_table">
                    <table>
                        <thead>
                            <tr>
                                <th class="w-90px">S. No.</th>
                                <th>Name</th>
                                <th>Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($groupedPermissions->count()>0)
                                @foreach($groupedPermissions as $module => $permissions)
                                    <tr>
                                        <td>{{ $loop->iteration }}.</td>
                                        <td>{{ trans('cruds.'.$module.'.title_singular') }}</td>
                                        <td>
                                            <div class="per_data_field">
                                                @foreach($permissions as $permission)
                                                    <span class="per_name">{{ $permission->{'title' } }}</span>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center">N/A</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">@lang('global.close')</button>
            </div>
        </div>
    </div>
</div>
