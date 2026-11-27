@extends('catalog.layout')

@section('title', 'Giỏ hàng | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="breadcrumb">
        <a href="{{ route('catalog.home') }}">Trang chủ</a>
        <span>/</span>
        <span>Giỏ hàng</span>
    </div>

    <div class="page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <span class="kicker">GIỎ HÀNG CỦA BẠN</span>
            <h1>Giỏ hàng</h1>
            <p>Kiểm tra lại mẫu hoa và số lượng trước khi xác nhận đặt hàng.</p>
        </div>

        @if(!empty($summary['items']))
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                @method('DELETE')
                <button class="btn-danger-link" type="submit">Xóa toàn bộ giỏ hàng</button>
            </form>
        @endif
    </div>

    @if(empty($summary['items']))
        <div class="empty-state">
            <span>✿</span>
            <h3>Giỏ hàng của bạn đang trống</h3>
            <p>Hãy dạo quanh bộ sưu tập để chọn cho mình một bó hoa thật ưng ý.</p>
            <a class="button button-dark" href="{{ route('catalog.index') }}">Khám phá hoa tươi →</a>
        </div>
    @else
        <div class="cart-grid">
            <section class="cart-list">
                @foreach($summary['items'] as $item)
                    @php
                        $flower = $item['flower'];
                        $imageUrl = $flower && $flower->image_path
                            ? (\Illuminate\Support\Str::startsWith($flower->image_path, ['http://', 'https://'])
                                ? $flower->image_path
                                : \Illuminate\Support\Facades\Storage::disk('public')->url($flower->image_path))
                            : null;
                        $imagePanel = $flower ? (config('catalog_sample_image_panels', [])[$flower->name] ?? null) : null;
                    @endphp
                    <article class="cart-item">
                        <div class="cart-item-thumb">
                            @if($imagePanel !== null && $imageUrl)
                                <span class="flower-photo-panel" role="img" aria-label="{{ $item['name'] }}" style="background-image:url('{{ $imageUrl }}');background-size:500% auto;background-position:{{ $imagePanel * 25 }}% center"></span>
                            @elseif($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $item['name'] }}" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                                <span class="photo-placeholder" hidden>✿</span>
                            @else
                                <span class="photo-placeholder">✿</span>
                            @endif
                        </div>

                        <div>
                            <h2 class="cart-item-title">
                                @if($flower && $item['is_available'])
                                    <a href="{{ route('catalog.show', $flower->id) }}">{{ $item['name'] }}</a>
                                @else
                                    {{ $item['name'] }}
                                @endif
                            </h2>
                            <div class="cart-item-meta">
                                Đơn giá: <strong>{{ number_format($item['unit_price'], 0, ',', '.') }} đ</strong>
                                @if($flower)
                                    <span>· Tồn kho: {{ $item['stock'] }}</span>
                                @endif
                            </div>
                            <div class="cart-item-price">
                                Thành tiền: {{ number_format($item['subtotal'], 0, ',', '.') }} đ
                            </div>

                            @if($item['issue'])
                                <p class="field-error mb-0 mt-2">{{ $item['issue'] }}</p>
                            @endif
                        </div>

                        <div class="cart-item-actions">
                            @if($flower && $item['stock'] > 0 && $flower->status === \App\Models\Flower::STATUS_ACTIVE)
                                <div class="qty-form">
                                    @if($item['quantity'] > 1)
                                        <form method="POST" action="{{ route('cart.update', $item['flower_id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                            <button class="btn-soft" type="submit" aria-label="Giảm số lượng">−</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('cart.destroy', $item['flower_id']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-soft" type="submit" aria-label="Xóa sản phẩm">−</button>
                                        </form>
                                    @endif

                                    <form class="qty-form" method="POST" action="{{ route('cart.update', $item['flower_id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input class="qty-input" type="number" name="quantity" min="1" max="{{ $item['stock'] }}" value="{{ $item['quantity'] }}" aria-label="Số lượng {{ $item['name'] }}">
                                        <button class="btn-soft" type="submit">Cập nhật</button>
                                    </form>

                                    @if($item['quantity'] < $item['stock'])
                                        <form method="POST" action="{{ route('cart.update', $item['flower_id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                            <button class="btn-soft" type="submit" aria-label="Tăng số lượng">+</button>
                                        </form>
                                    @endif
                                </div>
                            @endif

                            <form method="POST" action="{{ route('cart.destroy', $item['flower_id']) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn-danger-link" type="submit">Xóa khỏi giỏ</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </section>

            <aside class="surface-card-cream">
                <h2 class="surface-title">Tóm tắt giỏ hàng</h2>

                <div class="summary-row">
                    <span>Số lượng sản phẩm</span>
                    <strong>{{ collect($summary['items'])->sum('quantity') }} sản phẩm</strong>
                </div>
                <div class="summary-row">
                    <span>Tạm tính</span>
                    <strong>{{ number_format($summary['total'], 0, ',', '.') }} đ</strong>
                </div>
                <div class="summary-row is-total">
                    <span>Tổng thanh toán</span>
                    <strong>{{ number_format($summary['total'], 0, ',', '.') }} đ</strong>
                </div>

                @if($summary['has_issues'])
                    <p class="field-error mt-2 mb-3">
                        Vui lòng xử lý các sản phẩm có cảnh báo trước khi tiến hành đặt hàng.
                    </p>
                    <button class="button button-dark w-100" type="button" disabled>Tiến hành đặt hàng</button>
                @else
                    <a class="button button-dark w-100 mt-3" href="{{ route('checkout.create') }}">
                        @auth
                            Tiến hành đặt hàng →
                        @else
                            Đăng nhập để đặt hàng →
                        @endauth
                    </a>
                @endif

                <a class="under-link d-inline-block mt-3" href="{{ route('catalog.index') }}">← Tiếp tục chọn hoa</a>
            </aside>
        </div>
    @endif
</div>
@endsection
