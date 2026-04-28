<div class="modal fade common_modal" id="EditCategory">
    <div class="modal-dialog modal-dialog-centered max-w-550">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Category</h4>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="EditCategoryForm"
                      data-href="{{ route('categories.update', $category->uuid) }}">

                    @csrf
                    @method('PUT')

                    @include('Category::category.partials.form', [
                        'category' => $category,
                        'parentCategories' => $parentCategories ?? []
                    ])

                </form>
            </div>
        </div>
    </div>
</div>