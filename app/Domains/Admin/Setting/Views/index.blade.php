@extends('Layouts::app')
@section('title', __('cruds.setting.title'))

@section('custom_css')
<link href="{{ asset('admin-assets/vendor/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
<style>
    .tab-container .tab-content .tab-item.hide {
        display: none;
    }
    .form-group{
        margin: 0px;
    }
    .card-footer{
        padding-top: 30px;
        border-top: 1px solid var(--light-main-bg);
        background-color: transparent;
    }
    label .btn{
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0px;
        border: 1px solid var(--light-main-bg);
        background-color: var(--light-main-bg);
        color: var(--soft-gold);
    }
    label .btn:hover,
    label .btn:focus,
    label .btn:active,
    label .btn:first-child:active{
        background-color: var(--soft-gold) !important;
        border: 1px solid var(--soft-gold) !important;
        color: var(--main-bg);
    }

</style>
@endsection

@section('main-content')

<div class="content_area">
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('cruds.setting.title')</h2>
        <a href="javascript:void(0);" class="fill-btn hidden_btn">Btn</a>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card p-3 p-md-4 max-w-888">
                <div class="tab-container setting_page_data">
                    <nav class="tab-nav">
                        <ul class="nav nav-underline nav-justified gap-0">
                            <li class="nav-item"><button class="nav-link setting-tab active" id="site-setting">@lang('cruds.setting.site')</button></li>
                            <li class="nav-item"><button class="nav-link setting-tab" id="content-setting">@lang('cruds.setting.content')</button></li>
                            <li class="nav-item"><button class="nav-link setting-tab" id="support-setting">@lang('cruds.setting.support')</button></li>
                            <li class="nav-item"><button class="nav-link setting-tab" id="early-access-setting">@lang('cruds.setting.early_access')</button></li>
                        </ul>
                    </nav>
                    <div class="tab-content p-sm-4 py-3">
                        <div class="tab-item" data-id="site-setting">
                            <h3>@lang('cruds.setting.site_setting')</h3>
                            <form class="msg-form" id="siteSettingform" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="setting_type" value="web">
                                <div class="card-body px-0 pb-0">
                                    <div class="row">
                                        @foreach($siteSettings as $key => $siteSetting)
                                            @if($siteSetting->type == 'text' || $siteSetting->type == 'number')
                                                <div class="mb-3 col-lg-12">
                                                    <div class="form-group">
                                                        <label class="form-label">{{ $siteSetting->display_name}} <span class="required">*</span></label>
                                                        <input type="{{$siteSetting->type}}" class="form-control" value="{{$siteSetting->value}}" name="{{$siteSetting->key}}" required />
                                                    </div>
                                                </div>
                                            @endif

                                            @if($siteSetting->type == 'image')
                                            @php
                                            $imageUrl = $siteSetting->image_url;
                                            if(empty($imageUrl) && $siteSetting->key == 'favicon'){
                                            $imageUrl = asset(config('constant.default.favicon'));
                                            } else if(empty($imageUrl) && $siteSetting->key == 'site_logo'){
                                            $imageUrl = asset(config('constant.default.logo'));
                                            } 
                                            @endphp
                                            <div class="mb-3 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <label class="form-label">{{ $siteSetting->display_name}} </label>
                                                    <input name="{{$siteSetting->key}}" type="file" class="dropify" id="image-input-{{$siteSetting->key}}" data-default-file="{{ $imageUrl }}" data-show-loader="true" data-errors-position="outside" data-allowed-file-extensions="jpeg png jpg ico JPG PNG"
                                                        accept="image/jpeg, image/png, image/jpg, image/x-icon, .ico" />
                                                </div>
                                            </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <div class="card-footer rounded-0 px-0 pb-0">
                                    <div class="form-label justify-content-center m-0 text-end">
                                        <button type="submit" class="fill-btn submitBtn">@lang('global.update')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-item hide" data-id="content-setting">
                            <h3>@lang('cruds.setting.content_setting')</h3>
                            <div class="msg-form" id="contentSettingform" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="setting_type" value="content">
                                <div class="card-body px-0 pb-0">
                                    <div class="row">
                                        @foreach($contentSettings as $key => $contentSetting)
                                        @if($contentSetting->type == 'text')
                                        <div class="mb-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <label class="form-label">{{ $contentSetting->display_name}} <span class="required">*</span></label>
                                                <textarea class="tinymce-editor" id="{{$contentSetting->key}}" name="{{$contentSetting->key}}" required
                                                    data-dir="{{ strpos($contentSetting->key, 'ar') !== false ? "rtl" : 'ltr' }}">{{$contentSetting->value}}</textarea>
                                            </div>
                                        </div>
                                        @endif

                                        @if($contentSetting->type == 'pdf')
                                        @php
                                        $pdfUrl = $contentSetting->pdf_url;
                                        if(empty($pdfUrl) && $contentSetting->key == 'site_about'){
                                        $pdfUrl = asset(config('constant.default.site_about'));
                                        } else if(empty($pdfUrl) && Str::startsWith($contentSetting->key, 'site_privacy_policy_')){
                                        $pdfUrl = asset(config('constant.default.site_privacy_policy'));
                                        } else if(empty($pdfUrl) && Str::startsWith($contentSetting->key, 'site_term_and_condition_')){
                                        $pdfUrl = asset(config('constant.default.site_term_and_condition'));
                                        }
                                        @endphp
                                        <div class="mb-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <label class="form-label d-flex justify-content-between align-items-center">{{ $contentSetting->display_name}} <a href="{{ $pdfUrl }}"
                                                        class="btn btn-outline-primary btn-sm pdf-view"
                                                        target="_blank"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        title="Show">
                                                        <i class="ri-eye-line"></i>
                                                    </a></label>
                                                <input name="{{$contentSetting->key}}" type="file" class="dropify" id="pdf-input-{{$contentSetting->key}}" data-default-file="{{ $pdfUrl }}" data-show-loader="true" data-errors-position="outside" data-allowed-file-extensions="pdf" accept="application/pdf" />
                                            </div>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                </div>
                                <div class="card-footer rounded-0 px-0 pb-0">
                                    <div class="form-label justify-content-center m-0 text-end">
                                        <button type="submit" class="fill-btn submitBtnContent">@lang('global.update')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--  --}}
                        <div class="tab-item hide" data-id="support-setting">
                            <h3>@lang('cruds.setting.support_setting')</h3>
                            <form class="msg-form" id="supportSettingform" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="setting_type" value="support">
                                <div class="card-body px-0 pb-0">
                                    <div class="row">
                                        <div class="col-12 mb-3 col-md-6">
                                            <div class="form-group">
                                                <label for="support_email" class="form-label">@lang('cruds.host_management.fields.email')<span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" id="support_email" name="support_email"
                                                    value="{{ $supportSettings['support_email']->value ?? '' }}" required>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-3 col-md-6">
                                            <div class="form-group number_code_country">
                                                <label for="support_contact" class="form-label">
                                                    @lang('cruds.host_management.fields.contact_number') <span class="text-danger">*</span>
                                                </label>
                                                <input type="tel" class="form-control" id="support_contact" name="support_contact"
                                                    value="{{ $supportSettings['support_contact']->value ?? '' }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer rounded-0 px-0 pb-0">
                                    <div class="form-label justify-content-center m-0 text-end">
                                        <button type="submit" class="fill-btn submitBtnSupport">@lang('global.update')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        {{--  --}}

                        {{--  Early Access --}}
                        <div class="tab-item hide" data-id="early-access-setting">
                            <h3>@lang('cruds.setting.early_access')</h3>
                            <form class="msg-form" id="earlyAccessSettingform" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="setting_type" value="early_access">
                                <div class="card-body px-0 pb-0">
                                    <div class="row">
                                        <div class="col-12 mb-3 col-md-12">
                                            <div class="form-group">
                                                <label for="early_access_title" class="form-label">@lang('cruds.early_access.fields.title')<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="early_access_title" name="early_access_title"
                                                    value="{{ $earlyAccessSettings['early_access_title']->value ?? '' }}" required>
                                            </div>
                                        </div>


                                        <div class="col-12 mb-3 col-md-12">
                                            <div class="form-group">
                                                <label for="early_access_body" class="form-label">
                                                    @lang('cruds.early_access.fields.body')
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <textarea
                                                    class="form-control"
                                                    id="early_access_body"
                                                    name="early_access_body"
                                                    rows="4"
                                                    required>{{ $earlyAccessSettings['early_access_body']->value ?? '' }}</textarea>
                                            </div>
                                        </div>




                                        <div class="col-12 mb-3 col-md-12">
                                            <div class="form-group number_code_country">
                                                <label for="early_access_footer" class="form-label">
                                                    @lang('cruds.early_access.fields.footer') 
                                                </label>
                                                <input type="text" class="form-control" id="early_access_footer" name="early_access_footer"
                                                    value="{{ $earlyAccessSettings['early_access_footer']->value ?? '' }}">
                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <div class="card-footer rounded-0 px-0 pb-0">
                                    <div class="form-label justify-content-center m-0 text-end">
                                        <button type="submit" class="fill-btn submitBtnEarlyAccess">@lang('global.update')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        {{--  --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('custom_js')

@include('Setting::partials.script')

@endsection