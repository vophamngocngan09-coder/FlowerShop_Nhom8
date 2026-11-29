@php
    $isExternalUrl = \Illuminate\Support\Str::startsWith($flower->image_path ?? '', ['http://', 'https://']);
    $imageUrl = $isExternalUrl
        ? $flower->image_path
        : \Illuminate\Support\Facades\Storage::disk('public')->url($flower->image_path ?? '');
    $isSpriteStrip = ! $isExternalUrl && \Illuminate\Support\Str::endsWith($flower->image_path ?? '', '-photo-strip.png');
    $imagePanel = $isSpriteStrip
        ? (config('catalog_sample_image_panels', [])[$flower->name] ?? null)
        : null;
@endphp
<article class="flower-card">
    <a class="flower-photo" href="{{ route('catalog.show', $flower->id) }}">
        @if($imagePanel !== null)
            <span class="flower-photo-panel" role="img" aria-label="{{ $flower->name }}" style="background-image:url('{{ $imageUrl }}');background-size:500% 100%;background-position:{{ $imagePanel * 25 }}% center"></span>
        @elseif($flower->image_path)
            <img src="{{ $imageUrl }}" alt="{{ $flower->name }}" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
            <span class="photo-placeholder" hidden>✿</span>
        @else
            <span class="photo-placeholder">✿</span>
        @endif
        @if((int)$flower->stock <= 0)<span class="stock-label">Tạm hết hàng</span>@endif
    </a>
    <div class="flower-info">
        <div class="flower-meta"><span>{{ $flower->category?->name ?? 'Hoa tươi' }}</span><span>✿</span></div>
        <h3><a href="{{ route('catalog.show', $flower->id) }}">{{ $flower->name }}</a></h3>
        <div class="flower-bottom"><strong>{{ number_format((float)$flower->price, 0, ',', '.') }} đ</strong><a class="round-arrow" href="{{ route('catalog.show', $flower->id) }}" aria-label="Xem {{ $flower->name }}">→</a></div>
    </div>
</article>
