@foreach ($categories as $category)
    <option value="{{ $category->id }}" @selected(old('parent_id') == $category->id)>
        {{ str_repeat('— ', $depth) }}{{ $category->category_name }}
    </option>
    @include('backend.category.partials.options', ['categories' => $category->subcategories, 'depth' => $depth + 1])
@endforeach
