<div class="modal fade edit_modal common_modal" id="AddProject" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    Add Project
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="AddProjectForm" enctype="multipart/form-data" class="common_form">
                    @csrf

                    {{-- Project Form --}}
                    @include('Project::partials.form')

                </form>
            </div>

        </div>
    </div>
</div>