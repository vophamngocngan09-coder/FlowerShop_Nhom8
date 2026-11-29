@extends('admin.layout')

@section('admin-title', 'Chi tiết sản phẩm')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Chi tiết sản phẩm</div>
            <h1 class="admin-page-title">{{ $flower->name }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.flowers.edit', $flower) }}" class="btn admin-btn-primary">Chỉnh sửa</a>
            <a href="{{ route('admin.flowers.index') }}" class="btn btn-outline-secondary">Quay lại</a>
        </div>
    </div>

    @php
        $imageUrl = $flower->image_path
            ? (\Illuminate\Support\Str::startsWith($flower->image_path, ['http://', 'https://'])
                ? $flower->image_path
                : \Illuminate\Support\Facades\Storage::disk('public')->url($flower->image_path))
            : null;
    @endphp

    <div class="admin-card">
        <div class="admin-card-body">
            <div class="row g-4">
                <div class="col-md-5">
                    @if($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $flower->name }}" class="admin-detail-image">
                    @else
                        <div class="admin-detail-image d-flex align-items-center justify-content-center" style="min-height: 260px; font-size: 64px; color: #b86463;">✿</div>
                    @endif
                </div>
                <div class="col-md-7">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Danh mục</dt>
                        <dd class="col-sm-8">{{ $flower->category?->name ?? 'Chưa phân loại' }}</dd>

                        <dt class="col-sm-4 text-muted">Giá bán</dt>
                        <dd class="col-sm-8 fw-bold text-danger">{{ number_format((float) $flower->price, 0, ',', '.') }} đ</dd>

                        <dt class="col-sm-4 text-muted">Tồn kho</dt>
                        <dd class="col-sm-8">{{ $flower->stock }} sản phẩm</dd>

                        <dt class="col-sm-4 text-muted">Trạng thái</dt>
                        <dd class="col-sm-8">
                            @if($flower->status === \App\Models\Flower::STATUS_ACTIVE)
                                <span class="admin-badge admin-badge-active">Đang bán</span>
                            @else
                                <span class="admin-badge admin-badge-inactive">Ngừng bán</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Lịch sử đơn hàng</dt>
                        <dd class="col-sm-8">{{ $hasOrders ? 'Đã phát sinh đơn hàng (chỉ nên ẩn/ngừng bán)' : 'Chưa có đơn hàng' }}</dd>

                        <dt class="col-sm-4 text-muted">Mô tả</dt>
                        <dd class="col-sm-8">{{ $flower->description ?: 'Chưa có mô tả.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
