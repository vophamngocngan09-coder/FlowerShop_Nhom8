@extends('admin.layout')

@section('admin-title', 'Thêm sản phẩm')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Sản phẩm hoa</div>
            <h1 class="admin-page-title">Thêm sản phẩm mới</h1>
        </div>
        <a href="{{ route('admin.flowers.index') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.flowers.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label" for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="category_id">Danh mục <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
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
                        <input id="price" type="number" name="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="stock">Số lượng tồn kho <span class="text-danger">*</span></label>
                        <input id="stock" type="number" name="stock" min="0" step="1" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="status">Trạng thái <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="{{ \App\Models\Flower::STATUS_ACTIVE }}" @selected(old('status', \App\Models\Flower::STATUS_ACTIVE) === \App\Models\Flower::STATUS_ACTIVE)>Đang bán</option>
                            <option value="{{ \App\Models\Flower::STATUS_INACTIVE }}" @selected(old('status') === \App\Models\Flower::STATUS_INACTIVE)>Ngừng bán</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="image">Hình ảnh sản phẩm (JPG, PNG, WEBP, tối đa 2MB)</label>
                        <input id="image" type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="description">Mô tả sản phẩm</label>
                        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn admin-btn-primary">Lưu sản phẩm</button>
                    <a href="{{ route('admin.flowers.index') }}" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection
