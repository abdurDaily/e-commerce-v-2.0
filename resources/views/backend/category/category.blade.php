@extends('backend.layout')
@section('backend_content')
    <style>
        .cat-tree, .cat-tree ul { list-style: none; margin: 0; padding: 0; }
        .cat-tree ul { margin-left: 1.25rem; padding-left: 1rem; border-left: 1px dashed #d9dee3; }
        .cat-tree summary { list-style: none; cursor: pointer; }
        .cat-tree summary::-webkit-details-marker { display: none; }
        .cat-tree .cat-caret { transition: transform .15s; }
        .cat-tree details[open] > summary .cat-caret { transform: rotate(90deg); }
        .cat-row { border-radius: .375rem; padding: .4rem .5rem; }
        .cat-row:hover { background: rgba(105, 108, 255, .08); }
        .cat-row .cat-actions { opacity: 0; transition: opacity .15s; }
        .cat-row:hover .cat-actions, .cat-row:focus-within .cat-actions { opacity: 1; }
        @media (hover: none) { .cat-row .cat-actions { opacity: 1; } }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-center my-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Categories</h4>
            <span class="text-muted">Manage categories and nested sub categories</span>
        </div>
        <span class="badge bg-label-primary fs-6"><i class="bx bx-category me-1"></i>{{ $total }} total</span>
    </div>

    <div class="row g-4 mb-4">
        {{-- ADD FORM --}}
        <div class="col-lg-4">
            <div class="card position-sticky" style="top: 90px">
                <div class="card-header d-flex align-items-center">
                    <i class="bx bx-plus-circle fs-4 text-primary me-2"></i>
                    <h5 class="mb-0" id="form-title">Add Category</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('category.store') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="parent_id">Parent category</label>
                            <select name="parent_id" id="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">None (top level)</option>
                                @include('backend.category.partials.options', ['categories' => $categories, 'depth' => 0])
                            </select>
                            <div class="form-text">Leave as "None" to create a main category.</div>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-purchase-tag"></i></span>
                                <input id="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Electronics" type="text" name="name" value="{{ old('name') }}" required>
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bx bx-save me-1"></i> Save
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- TREE --}}
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center">
                    <i class="bx bx-sitemap fs-4 text-primary me-2"></i>
                    <h5 class="mb-0">All Categories</h5>
                </div>
                <div class="card-body">
                    @if ($categories->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-folder-open display-4 d-block mb-2"></i>
                            No categories yet. Add your first one from the form.
                        </div>
                    @else
                        <ul class="cat-tree">
                            @include('backend.category.partials.tree', ['categories' => $categories])
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('backend_js')
    <script>
        // "Add sub category" button: preselect the parent in the form
        document.querySelectorAll('.js-add-child').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                document.getElementById('parent_id').value = btn.dataset.id;
                document.getElementById('form-title').textContent = 'Add Sub Category to "' + btn.dataset.name + '"';
                const name = document.getElementById('name');
                name.scrollIntoView({ behavior: 'smooth', block: 'center' });
                name.focus();
            });
        });

        // Confirm before delete
        document.querySelectorAll('.js-delete').forEach(form => {
            form.addEventListener('submit', e => {
                e.preventDefault();
                Swal.fire({
                    title: 'Delete "' + form.dataset.name + '"?',
                    text: 'All of its sub categories will be deleted too.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff3e1d',
                    confirmButtonText: 'Yes, delete',
                }).then(result => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>

    @if (session()->has('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 2500,
            });
        </script>
    @endif
@endpush
