@extends('admin.layout')

@section('admin-title', 'Sửa sản phẩm')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Sản phẩm hoa</div>
            <h1 class="admin-page-title">Chỉnh sửa: {{ $flower->name }}</h1>
        </div>
        <a href="{{ route('admin.flowers.index') }}" class="btn btn-outline-secondary">Quay lại</a>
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
            <form method="POST" action="{{ route('admin.flowers.update', $flower) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label" for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $flower->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="category_id">Danh mục <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $flower->category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="price">Giá bán (đ) <span class="text-danger">*</span></label>
                        <input id="price" type="number" name="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', (float) $flower->price) }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="stock">Số lượng tồn kho <span class="text-danger">*</span></label>
                        <input id="stock" type="number" name="stock" min="0" step="1" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $flower->stock) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="status">Trạng thái <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="{{ \App\Models\Flower::STATUS_ACTIVE }}" @selected(old('status', $flower->status) === \App\Models\Flower::STATUS_ACTIVE)>Đang bán</option>
                            <option value="{{ \App\Models\Flower::STATUS_INACTIVE }}" @selected(old('status', $flower->status) === \App\Models\Flower::STATUS_INACTIVE)>Ngừng bán</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="image">Cập nhật hình ảnh mới (bỏ trống nếu giữ ảnh cũ)</label>
                        <input id="image" type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($imageUrl)
                            <div class="mt-2 d-flex align-items-center gap-3">
                                <img src="{{ $imageUrl }}" alt="{{ $flower->name }}" class="admin-thumb">
                                <small class="text-muted">Ảnh hiện tại: {{ $flower->image_path }}</small>
                            </div>
                        @endif
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="description">Mô tả sản phẩm</label>
                        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $flower->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn admin-btn-primary">Cập nhật sản phẩm</button>
                    <a href="{{ route('admin.flowers.index') }}" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection
