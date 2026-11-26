<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FlowerShop | Hoa tươi cho ngày đặc biệt')</title>
    <meta name="description" content="Khám phá và chọn những mẫu hoa tươi tại FlowerShop.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
</head>
<body>
<header class="header">
    <div class="header-strip">Hoa tươi được chọn lựa mỗi ngày <span>·</span> Trao gửi yêu thương theo cách của bạn</div>
    <div class="container header-main">
        <a class="brand" href="{{ route('catalog.home') }}"><span class="brand-icon">✿</span><span><strong>FlowerShop</strong><small>FLOWERS & LITTLE MOMENTS</small></span></a>
        <form class="header-search" action="{{ route('catalog.index') }}" method="GET" role="search">
            <label class="sr-only" for="header-search">Tìm hoa theo tên</label>
            <input id="header-search" name="q" type="search" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Bạn đang tìm mẫu hoa nào?">
            <button type="submit" aria-label="Tìm kiếm">⌕</button>
        </form>
        <a class="header-contact" href="{{ route('catalog.index') }}">Khám phá hoa <span>→</span></a>
    </div>
    <nav class="navigation" aria-label="Danh mục">
        <div class="container nav-content">
            <a href="{{ route('catalog.home') }}">Trang chủ</a>
            <a href="{{ route('catalog.index') }}">Tất cả hoa</a>
            @foreach(($categories ?? collect())->take(6) as $navCategory)
                <a href="{{ route('catalog.category', $navCategory->id) }}">{{ $navCategory->name }}</a>
            @endforeach
        </div>
    </nav>
</header>
<main>@if($errors->any())<div class="container mt-3"><div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif @yield('content')</main>
<footer class="footer"><div class="container footer-content"><div class="brand footer-brand"><span class="brand-icon">✿</span><span><strong>FlowerShop</strong><small>FLOWERS & LITTLE MOMENTS</small></span></div><p>Mỗi đóa hoa là một lời nhắn dịu dàng.</p><a href="{{ route('catalog.index') }}">Xem bộ sưu tập hoa <span>→</span></a></div><div class="footer-bottom">© {{ date('Y') }} FlowerShop</div></footer>
</body>
</html>
