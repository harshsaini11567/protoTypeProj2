<div class="form_area">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="name" class="form-label">@lang('cruds.member_management.fields.name')<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ isset($user) ? $user->name : '' }}" required>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="email" class="form-label">@lang('cruds.member_management.fields.email')<span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" value="{{ isset($user) ? $user->email : '' }}" required autocomplete="username">
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group number_code_country">
                <label for="contact_number" class="form-label">@lang('cruds.member_management.fields.contact_number')<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="contact_number" name="contact_number" value="{{ isset($user) ? $user->contact_number : '' }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="instagram_handle" class="form-label">@lang('cruds.member_management.fields.instagram_handle')<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="instagram_handle" name="instagram_handle" value="{{ isset($user) ? $user->instagram_handle : '' }}" required>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="tiktok" class="form-label">@lang('cruds.member_management.fields.tiktok')</label>
                <input type="text" class="form-control" id="tiktok" name="tiktok" value="{{ isset($user) ? $user->tiktok : '' }}">
            </div>
        </div>


        <div class="col-12 col-md-12">
            <div class="form-group position-relative select2_parent">
                <label for="event_location_id" class="form-label">
                    @lang('cruds.member_management.fields.city')
                    <span class="text-danger">*</span>
                </label>

                <select name="event_location_id"
                        id="event_location_id"
                        class="form-control select2_field default_select outline_gray" required>

                    <option value="">
                        @lang('global.select') @lang('cruds.member_management.fields.city')
                    </option>

                    @foreach($eventLocations as $location)
                        <option value="{{ $location->id }}"
                            {{ isset($user) && $user->event_location_id == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>


        {{-- <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="venue_name" class="form-label">@lang('cruds.member_management.fields.venue_name')</label>
                <input type="text" class="form-control" id="venue_name" name="venue_name" value="{{ isset($user) ? $user->venue_name : '' }}">
            </div>
        </div> --}}

        {{-- <div class="col-12 col-md-12">
            <div class="form-group">
                <label class="form-label">@lang('cruds.member_management.fields.upload_profile_image')</label>
                <input
                    name="upload_image"
                    type="file"
                    class="dropify"
                    id="image-input-upload"
                    accept="image/*"
                    data-default-file="{{ $user->image_url  }}"
                />
            </div>
        </div> --}}



        {{-- Upload input --}}
        <div class="col-12 mb-3 form-group position-relative">
            <label class="form-label">Profile Images</label>
            <input type="file" id="profileImagesInput" name="profile_images[]" class="form-control input_field_data" multiple accept="image/*">
            <div class="custom_file_group">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
                        <path d="M47.4997 22.4999H27.5001V2.49984C27.5001 1.12014 26.3799 0 24.9998 0C23.6201 0 22.4999 1.12014 22.4999 2.49984V22.4999H2.49984C1.12014 22.4999 0 23.6201 0 24.9998C0 26.3799 1.12014 27.5001 2.49984 27.5001H22.4999V47.4997C22.4999 48.8799 23.6201 50 24.9998 50C26.3799 50 27.5001 48.8799 27.5001 47.4997V27.5001H47.4997C48.8799 27.5001 50 26.3799 50 24.9998C50 23.6201 48.8799 22.4999 47.4997 22.4999Z" fill="white"/>
                    </svg>
                </span>
                <p class="ChooseProfileText">Add Profile Images</p>
            </div>
        </div>

        {{-- New images preview --}}
        <div class="col-12">
            <div class="row" id="newImagesPreview">
                
            </div>
        </div>

        {{-- Existing images --}}
        <div class="col-12">
            <div class="row mb-3" id="existingImages">
                @foreach($user->profileImages as $image)
                    <div class="col-6 col-md-3 text-center image-box new-image-box position-relative" data-id="{{ $image->id }}">
                        <img src="{{ $image->file_url }}" class="img-fluid rounded border mb-3">
                        <div class="form-check form_new_check mt-2 ms-2 position-absolute left-0 top-0">
                            <input type="radio"
                                name="featured_image_id"
                                value="{{ $image->id }}"
                                class="form-check-input"
                                {{ $image->is_featured ? 'checked' : '' }}>
                            {{-- <label class="form-check-label">Featured</label> --}}
                        </div>

                        <button type="button" class="btn btn-sm btn-danger mt-2 mr-2 delete-existing-image">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    

        {{-- <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="venue_type" class="form-label">@lang('cruds.member_management.fields.venue_type')</label>
                <select name="venue_type" id="venue_type" class="form-control select2_field user_role_select2 default_select outline_gray">
                    <option value="">@lang('global.select') @lang('cruds.member_management.fields.venue_type')</option>
                    @foreach ($venueTypes as $type)
                    <option value="{{ $type->id }}" {{ isset($user) && $user->venue_type == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div> --}}

        {{-- <div class="col-12 col-md-12">
            <div class="form-group">
                <label for="venue_description" class="form-label">@lang('cruds.member_management.fields.venue_description')</label>
                <textarea class="form-control" id="venue_description" name="venue_description">{{ isset($user) ? $user->venue_description : '' }}</textarea>
            </div>
        </div> --}}

        @if(!isset($user))
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="password" class="form-label">@lang('global.login_password')<span class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="new-password">
                    <div class="input-group-text toggle-password show-password" data-password="false">
                        <span class="password-eye"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="password_confirmation" class="form-label">@lang('cruds.member_management.fields.confirm_password')<span class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password" required autocomplete="new-password">
                    <div class="input-group-text toggle-password show-password" data-password="false">
                        <span class="password-eye"></span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div> 

<div class="card-footer">
    <div class="form_btn p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">@lang('global.close')</button>
        <button type="submit" class="submitBtn fill-btn">{{ isset($user) ? __('global.update') : __('global.save') }}</button>
    </div>
</div>


<script>

    </script>