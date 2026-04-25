<div class="modal fade" id="EditCategory">
    <div class="modal-dialog modal-dialog-centered max-w-550">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Edit Category</h5>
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