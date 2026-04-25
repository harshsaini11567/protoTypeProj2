<div class="modal fade edit_modal common_modal" id="editHostUser" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <h4 class="modal-title" id="editHostUserLabel">
                    @lang('global.edit') @lang('cruds.host_management.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('global.close')"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">
                <form id="editHostUserForm" method="POST" action="{{ route('host-management.update', $user->uuid ?? '') }}" enctype="multipart/form-data" class="common_form">
                    @csrf
                    @method('PUT')
                    @include('HostManagement::partials.form')
                </form>
            </div>
        </div>
    </div>
</div>
