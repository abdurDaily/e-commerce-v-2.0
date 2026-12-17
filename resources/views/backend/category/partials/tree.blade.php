@foreach ($categories as $category)
    @php $children = $category->subcategories; @endphp
    <li>
        @if ($children->isNotEmpty())
            <details open>
                <summary>
                    @include('backend.category.partials.row', ['category' => $category, 'count' => $children->count()])
                </summary>
                <ul>
                    @include('backend.category.partials.tree', ['categories' => $children])
                </ul>
            </details>
        @else
            @include('backend.category.partials.row', ['category' => $category, 'count' => 0])
        @endif
    </li>
@endforeach
