<div class="modal fade edit_modal common_modal" id="EditProject" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    Edit Project
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="EditProjectForm" data-href="{{ route('project.update', $project->uuid) }}">
                    @csrf
                    @method('PUT')

                    {{-- Project Form --}}
                    @include('Project::partials.form')

                </form>
            </div>

        </div>
    </div>
</div>