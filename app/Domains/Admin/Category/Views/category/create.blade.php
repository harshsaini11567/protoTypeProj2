<div class="modal fade edit_modal common_modal" id="AddCategory" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog max-w-550 modal-dialog-centered">
        <div class="modal-content">
            
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    @lang('global.add') @lang('cruds.category.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <form id="AddCategoryForm" enctype="multipart/form-data" class="common_form" data-href="{{ route('categories.store') }}">
                    @csrf
                    @include('Category::category.partials.form')
                </form>
            </div>
            
        </div>
    </div>
</div>
