<x-template title="Home Page">
    <div class="container">
        <div class="row">
            <div class="col-12 my-4">
                <form method="GET" action="{{ route('home') }}" class="d-flex">
                    <input type="hidden" name="search" value="{{ request()->input('search') }}"/>
                    <select name="category" class="form-select me-2">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request()->input('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <select name="sort" class="form-select me-2">
                        <option value="">Sort By</option>
                        <option value="price_asc" {{ request()->input('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request()->input('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    {{-- Reset Filters --}}
                    @if(request()->input('category') || request()->input('sort') || request()->input('search'))
                        <a href="{{ route('home') }}" class="btn btn-secondary ms-2">Reset</a>
                    @endif
                </form>
            </div>
            @foreach ($products as $item)
                <div class="col-md-3 mb-4 d-flex">
                    <x-product-card 
                        :title="$item->name"
                        :description="$item->description"
                        :image="$item->image" 
                        :price="$item->price"
                        :slug="$item->slug"
                    />
                </div>
            @endforeach
            <div class="col-12 d-flex justify-content-center">
                {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</x-template>