<div class="cat-row d-flex align-items-center gap-2">
    @if ($count)
        <i class="bx bx-chevron-right cat-caret text-muted"></i>
        <i class="bx bxs-folder text-warning fs-5"></i>
    @else
        <i class="bx bx-chevron-right invisible"></i>
        <i class="bx bx-purchase-tag text-secondary fs-5"></i>
    @endif

    <span class="fw-semibold">{{ $category->category_name }}</span>
    @if ($count)
        <span class="badge rounded-pill bg-label-secondary">{{ $count }}</span>
    @endif

    <div class="cat-actions ms-auto d-flex gap-1">
        <button type="button" class="btn btn-sm btn-icon btn-outline-primary js-add-child"
            data-id="{{ $category->id }}" data-name="{{ $category->category_name }}"
            title="Add sub category" aria-label="Add sub category to {{ $category->category_name }}">
            <i class="bx bx-plus"></i>
        </button>
        <form action="{{ route('category.destroy', $category) }}" method="post" class="js-delete" data-name="{{ $category->category_name }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger"
                title="Delete" aria-label="Delete {{ $category->category_name }}">
                <i class="bx bx-trash"></i>
            </button>
        </form>
    </div>
</div>
