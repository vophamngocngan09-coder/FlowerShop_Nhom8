@extends('catalog.layout')
@section('title', $flower->name.' | FlowerShop')
@section('content')
<div class="container breadcrumb"><a href="{{ route('catalog.home') }}">Trang chủ</a><span>/</span><a href="{{ route('catalog.index') }}">Hoa tươi</a>@if($flower->category)<span>/</span><a href="{{ route('catalog.category', $flower->category_id) }}">{{ $flower->category->name }}</a>@endif<span>/</span><span>{{ $flower->name }}</span></div>
<section class="container detail-layout"><div class="detail-photo">@php
$isExternalUrl = \Illuminate\Support\Str::startsWith($flower->image_path ?? '', ['http://', 'https://']);
$imageUrl = $isExternalUrl ? $flower->image_path : \Illuminate\Support\Facades\Storage::disk('public')->url($flower->image_path ?? '');
$isSpriteStrip = ! $isExternalUrl && \Illuminate\Support\Str::endsWith($flower->image_path ?? '', '-photo-strip.png');
$imagePanel = $isSpriteStrip ? (config('catalog_sample_image_panels', [])[$flower->name] ?? null) : null;
@endphp
@if($imagePanel !== null)<div class="detail-photo-panel" role="img" aria-label="{{ $flower->name }}" style="background-image:url('{{ $imageUrl }}');background-size:500% 100%;background-position:{{ $imagePanel * 25 }}% center"></div>@elseif($flower->image_path)<img src="{{ $imageUrl }}" alt="{{ $flower->name }}" onerror="this.hidden=true;this.nextElementSibling.hidden=false"><div class="photo-placeholder" hidden>✿</div>@else<div class="photo-placeholder">✿</div>@endif</div><div class="detail-info"><span class="kicker">{{ $flower->category?->name ?? 'FLOWER COLLECTION' }}</span><h1>{{ $flower->name }}</h1><p class="detail-price">{{ number_format((float)$flower->price, 0, ',', '.') }} đ</p><div class="divider"></div><p class="availability"><span class="availability-dot {{ (int)$flower->stock > 0 ? '' : 'is-out' }}"></span>{{ (int)$flower->stock > 0 ? 'Còn hàng' : 'Tạm hết hàng' }} @if($flower->stock > 0)<span>· Còn {{ $flower->stock }} sản phẩm</span>@endif</p><div class="description">{!! nl2br(e($flower->description ?: 'Một mẫu hoa được chuẩn bị cẩn thận để gửi trao lời chúc và tình cảm của bạn.')) !!}</div><div class="buy-placeholder">
@if($flower->stock <= 0)
<button class="button button-dark" disabled>Hết hàng</button>
@elseif(\Illuminate\Support\Facades\Route::has('cart.store'))
<form method="POST" action="{{ route('cart.store') }}">@csrf
<input type="hidden" name="flower_id" value="{{ $flower->id }}">
<label for="quantity">Số lượng</label><input class="form-control mb-2" id="quantity" name="quantity" type="number" min="1" max="{{ $flower->stock }}" value="1" required>
<button class="button button-dark" type="submit">Thêm vào giỏ hàng</button></form>
@else
<button class="button button-dark" disabled>Thêm vào giỏ hàng</button><small>Chờ kết nối giỏ hàng của Thành viên 2.</small>
@endif</div><p class="detail-footnote">Thông tin hoa, giá và tình trạng được lấy từ dữ liệu FlowerShop.</p></div></section>
@if($relatedFlowers->isNotEmpty())<section class="container related-section"><div class="section-head"><div><span class="kicker">CÙNG DANH MỤC</span><h2>Những mẫu hoa khác</h2></div><a class="under-link" href="{{ $flower->category_id ? route('catalog.category', $flower->category_id) : route('catalog.index') }}">Xem thêm →</a></div><div class="product-grid">@foreach($relatedFlowers as $flower)@include('catalog.partials.flower-card', ['flower' => $flower])@endforeach</div></section>@endif
@endsection
