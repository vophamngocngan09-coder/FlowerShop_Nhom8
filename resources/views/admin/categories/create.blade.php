@extends('admin.layout')

@section('admin-title', 'Thêm danh mục')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Danh mục sản phẩm</div>
            <h1 class="admin-page-title">Thêm danh mục mới</h1>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Tên danh mục <span class="text-danger">*</span></label>
                    <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="description">Mô tả</label>
                    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="status">Trạng thái <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="{{ \App\Models\Category::STATUS_ACTIVE }}" @selected(old('status', \App\Models\Category::STATUS_ACTIVE) === \App\Models\Category::STATUS_ACTIVE)>Hiển thị</option>
                        <option value="{{ \App\Models\Category::STATUS_INACTIVE }}" @selected(old('status') === \App\Models\Category::STATUS_INACTIVE)>Ẩn</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn admin-btn-primary">Lưu danh mục</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection
