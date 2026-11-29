@extends('catalog.layout')

@section('title', ($pageTitle ?? 'Tất cả hoa').' | FlowerShop')

@section('content')

<div class="container breadcrumb">
    <a href="{{ route('catalog.home') }}">Trang chủ</a>
    <span>/</span>
    <a href="{{ route('catalog.index') }}">Hoa tươi</a>

    @if($activeCategory)
        <span>/</span>
        <span>{{ $activeCategory->name }}</span>
    @endif
</div>

<section class="container catalog-section">

    <div class="section-head catalog-heading">
        <div>
            <span class="kicker">FLOWERS FOR EVERY MOMENT</span>
            <h1>{{ $pageTitle }}</h1>
            <p>Tìm sắc hoa phù hợp với điều bạn muốn gửi trao.</p>
        </div>

        <span class="count">{{ $flowers->total() }} mẫu hoa</span>
    </div>

    <div class="catalog-layout">

        <aside class="filter-card">

            <form
                method="GET"
                action="{{ $activeCategory ? route('catalog.category', $activeCategory->id) : route('catalog.index') }}"
            >

                <h2>Lọc sản phẩm</h2>

                <label for="q">Tìm theo tên hoa</label>

                <input
                    class="input form-control"
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Ví dụ: hoa hồng"
                >

                @if(!$activeCategory)

                    <label for="category_id">Danh mục</label>

                    <select
                        class="input form-select"
                        id="category_id"
                        name="category_id"
                    >
                        <option value="">Tất cả danh mục</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(
                                    (string)($filters['category_id'] ?? '') ===
                                    (string)$category->id
                                )
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                @endif

                <label>Khoảng giá (đ)</label>

                <div class="price-inputs">

                    <input
                        class="input form-control"
                        aria-label="Giá tối thiểu"
                        name="min_price"
                        type="number"
                        min="0"
                        step="1000"
                        value="{{ $filters['min_price'] ?? '' }}"
                        placeholder="Từ"
                    >

                    <input
                        class="input form-control"
                        aria-label="Giá tối đa"
                        name="max_price"
                        type="number"
                        min="0"
                        step="1000"
                        value="{{ $filters['max_price'] ?? '' }}"
                        placeholder="Đến"
                    >

                </div>

                <label for="sort">Sắp xếp</label>

                <select
                    class="input form-select"
                    id="sort"
                    name="sort"
                >
                    <option
                        value="newest"
                        @selected(($filters['sort'] ?? 'newest') === 'newest')
                    >
                        Mới nhất
                    </option>

                    <option
                        value="price_asc"
                        @selected(($filters['sort'] ?? '') === 'price_asc')
                    >
                        Giá tăng dần
                    </option>

                    <option
                        value="price_desc"
                        @selected(($filters['sort'] ?? '') === 'price_desc')
                    >
                        Giá giảm dần
                    </option>

                    <option
                        value="name_asc"
                        @selected(($filters['sort'] ?? '') === 'name_asc')
                    >
                        Tên A–Z
                    </option>
                </select>

                <button
                    class="button button-dark filter-button"
                    type="submit"
                >
                    Áp dụng bộ lọc
                </button>

                <a
                    class="clear-filter"
                    href="{{ $activeCategory ? route('catalog.category', $activeCategory->id) : route('catalog.index') }}"
                >
                    Xóa điều kiện lọc
                </a>

            </form>

            <div class="category-links">

                <h3>Danh mục hoa</h3>

                <a
                    class="{{ !$activeCategory ? 'is-active' : '' }}"
                    href="{{ route('catalog.index') }}"
                >
                    Tất cả hoa <span>→</span>
                </a>

                @foreach($categories as $category)

                    <a
                        class="{{ $activeCategory?->id === $category->id ? 'is-active' : '' }}"
                        href="{{ route('catalog.category', $category->id) }}"
                    >
                        {{ $category->name }} <span>→</span>
                    </a>

                @endforeach

            </div>

        </aside>

        <div class="catalog-results">

            @if(!empty($filters['q']))
                <p class="search-caption">
                    Kết quả tìm kiếm cho “{{ $filters['q'] }}”
                </p>
            @endif

            @if($flowers->isNotEmpty())

                <div class="product-grid">

                    @foreach($flowers as $flower)

                        @include(
                            'catalog.partials.flower-card',
                            ['flower' => $flower]
                        )

                    @endforeach

                </div>

                <div class="pagination-wrap">
                    {{ $flowers->links('pagination::bootstrap-5') }}
                </div>

            @else

                <div class="empty-state">

                    <span>✿</span>

                    <h3>Chưa tìm thấy mẫu hoa phù hợp</h3>

                    <p>
                        Hãy thử tên hoa khác hoặc điều chỉnh danh mục và khoảng giá.
                    </p>

                    <a
                        class="button button-outline"
                        href="{{ route('catalog.index') }}"
                    >
                        Xem tất cả hoa
                    </a>

                </div>

            @endif

        </div>

    </div>

</section>

@endsection
