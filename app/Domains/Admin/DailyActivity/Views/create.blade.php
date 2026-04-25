<div class="modal fade edit_modal common_modal" id="AddActivity" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h4 class="modal-title">Add Daily Activity</h4>
                    <p class="activity_headPara">Log your daily progress and sync with the team.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="AddActivityForm" enctype="multipart/form-data" class="common_form">
                    @csrf

                    {{-- Daily Activity Form --}}
                    @include('DailyActivity::partials.form')

                </form>
            </div>
        </div>
    </div>
</div>