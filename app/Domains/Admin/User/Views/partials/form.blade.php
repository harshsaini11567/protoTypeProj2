<div class="form_area">
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label for="name" class="form-label">@lang('cruds.user.fields.name') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" value="{{ isset($user) ? $user->name : '' }}" required>
        </div>
    </div>
    {{-- <div class="col-12 col-md-6">
        <div class="form-group">
            <label for="username" class="form-label">@lang('cruds.user.fields.username')<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="username" name="username" value="{{ isset($user) ? $user->username : '' }}" required >
        </div>
    </div> --}}
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label for="email" class="form-label">@lang('cruds.user.fields.email')<span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email" value="{{ isset($user) ? $user->email : '' }}" required >
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label for="contact_number" class="form-label">@lang('cruds.user.fields.contact_number')<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="contact_number" name="contact_number" value="{{ isset($user) ? $user->contact_number : '' }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required >
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="form-group select2-parent-user-role position-relative select2_parent">
            <label for="role" class="form-label">@lang('cruds.user.fields.role')  <span class="text-danger">*</span></label>
            <select name="role" id="role" class="form-control select2_field user_role_select2 default_select outline_gray">
                <option value="">@lang('global.select') @lang('cruds.user.fields.role')</option>
                @foreach ($roles as $role)
                    <option value="{{$role->id}}" {{ isset($user) && $user->roles->contains($role->id) ? 'selected' : '' }}>{{$role->name}}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if(!isset($user))
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="password" class="form-label">@lang('global.login_password')</label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" tabindex="2" required autocomplete="new-password">
                    <div class="input-group-text toggle-password show-password" data-password="false">
                        <span class="password-eye"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="password_confirmation" class="form-label">@lang('cruds.user.fields.confirm_password')</label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Enter your password" tabindex="2" required autocomplete="new-password">
                    <div class="input-group-text toggle-password show-password" data-password="false">
                        <span class="password-eye"></span>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" id="approval_status" name="approval_status" class="form-control" value="1">
    @endif
</div>
<div class="card-footer">
    <div class="form_btn p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">@lang('global.close')</button>
        <button type="submit" class="submitBtn fill-btn">{{ isset($user) ? __('global.update') : __('global.save') }}</button>
    </div>
</div>