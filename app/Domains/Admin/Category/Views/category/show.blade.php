<div class="modal fade common_modal" id="ViewCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            {{-- HEADER --}}
            <div class="modal-header">
                <h4 class="modal-title">
                    @lang('global.show') @lang('cruds.category.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>

                                {{-- NAME --}}
                                <tr>
                                    <th style="width:180px;">Name</th>
                                    <td>{{ $category->name ?? 'N/A' }}</td>
                                </tr>

                                {{-- TYPE --}}
                                <tr>
                                    <th>Type</th>
                                    <td>
                                        @if($category->parent_id)
                                            <span class="badge bg-info">Sub Category</span>
                                        @else
                                            <span class="badge bg-success">Category</span>
                                        @endif
                                    </td>
                                </tr>

                                {{-- PARENT CATEGORY --}}
                                <tr>
                                    <th>Parent Category</th>
                                    <td>
                                        {{ $category->parent->name ?? '-' }}
                                    </td>
                                </tr>

                                {{-- CREATED BY --}}
                                <tr>
                                    <th>Created By</th>
                                    <td>{{ $category->creator->name ?? '-' }}</td>
                                </tr>

                                {{-- UPDATED BY --}}
                                <tr>
                                    <th>Updated By</th>
                                    <td>{{ $category->updater->name ?? '-' }}</td>
                                </tr>

                                {{-- CREATED AT --}}
                                <tr>
                                    <th>Created At</th>
                                    <td>
                                        {{ $category->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}
                                    </td>
                                </tr>

                                {{-- UPDATED AT --}}
                                <tr>
                                    <th>Updated At</th>
                                    <td>
                                        {{ $category->updated_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button" class="fill-btn" data-bs-dismiss="modal">
                    @lang('global.close')
                </button>
            </div>

        </div>
    </div>
</div>