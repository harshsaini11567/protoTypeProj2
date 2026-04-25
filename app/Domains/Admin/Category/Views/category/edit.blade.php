<div class="modal fade edit_modal common_modal" id="EditCategory" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog max-w-550 modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.edit') @lang('cruds.category.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" enctype="multipart/form-data">
                <form id="EditCategoryForm" data-href="{{route('categories.update', $category->uuid)}}">
                    @csrf
                    @method('PUT')
                    @include('Category::category.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>