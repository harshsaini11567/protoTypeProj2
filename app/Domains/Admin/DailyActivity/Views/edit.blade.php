<div class="modal fade edit_modal common_modal" id="EditActivity" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    Edit Daily Activity
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="EditActivityForm" data-href="{{ route('daily_activity.update', $activity->uuid) }}">
                    @csrf
                    @method('PUT')

                    {{-- Daily Activity Form --}}
                    @include('DailyActivity::partials.form')

                </form>
            </div>

        </div>
    </div>
</div>