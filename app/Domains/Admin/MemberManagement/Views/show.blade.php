<div class="modal fade common_modal" id="ViewMemberUser" tabindex="-1" aria-labelledby="viewMemberUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <h4 class="modal-title" id="viewMemberUserLabel">
                    @lang('global.show') @lang('cruds.member_management.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('global.close')"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="table-responsive normal_width_table">
                        <table class="table table-striped mb-0">
                            <tbody>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.member_management.fields.name')</th>
                                    <td>{{ $user->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.email')</th>
                                    <td>{{ $user->email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.contact_number')</th>
                                    <td>{{ $user->contact_number ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.instagram_handle')</th>
                                    <td>{{ $user->instagram_handle ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.tiktok')</th>
                                    <td>{{ $user->tiktok ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.role')</th>
                                    <td>{{ $user->roles->pluck('name')->implode(', ') ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.city')</th>
                                    <td>{{ $user->eventLocation?->name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.member_management.fields.status')</th>
                                    <td>{{ $user->status ? config('constant.status')[$user->status] : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.member_management.fields.created_at')</th>
                                    <td>{{ $user->created_at?->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                
                                {{-- <tr>
                                    <th>@lang('cruds.member_management.fields.profile_image')</th>
                                    <td>
                                     
                                        @if($user->image_url)
                                        <img src="{{ $user->image_url }}" class="host-profile-img">
                                        @else
                                         <span>@lang('messages.image_unavailable_error')</span>
                                        @endif
                                  
                                    </td>
                                </tr> --}}
                                
                                <tr>
                                    <th>@lang('cruds.member_management.fields.profile_image')</th>
                                    <td>
                                        @if(!empty($user->profile_images) && count($user->profile_images))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($user->profile_images as $image)
                                            <div class="profile-img-wrapper ">
                                                <img src="{{ $image['url'] }}" class="{{ $image['is_featured'] ? 'featured-profile-img' : 'host-profile-img' }}">
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        <span>@lang('messages.image_unavailable_error')</span>
                                        @endif
                                    </td>
                                </tr>
    
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">
                    @lang('global.close')
                </button>
            </div>

        </div>
    </div>
</div>
