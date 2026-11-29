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
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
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
        <div class="header-actions">
            @if(!auth()->check() || auth()->user()->isBuyer())
                <a class="header-pill header-pill-cart" href="{{ route('cart.index') }}">
                    <span>Giỏ hàng</span>
                    <span class="cart-badge">{{ $cartCount ?? 0 }}</span>
                </a>
            @endif

            @auth
                <details class="header-user-menu">
                    <summary class="header-pill">
                        <span>{{ auth()->user()->name }}</span>
                        <span>▾</span>
                    </summary>
                    <div class="header-user-dropdown">
                        <div class="header-user-meta">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->roleLabel() }}</span>
                        </div>
                        <a href="{{ route('profile.edit') }}">Hồ sơ cá nhân</a>
                        @if(auth()->user()->isBuyer())
                            <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
                        @endif
                        @if(auth()->user()->role === 'employee')
                            <a href="{{ route('employee.orders.index') }}">Quản lý đơn hàng</a>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}">Trang quản trị</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="header-logout-btn">Đăng xuất</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="header-pill" href="{{ route('login') }}">Đăng nhập</a>
                <a class="header-pill" href="{{ route('register') }}">Đăng ký</a>
            @endauth
        </div>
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
<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="container mt-3">
            <div class="alert alert-warning" role="alert">{{ session('warning') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="container mt-3">
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    @yield('content')
</main>
<footer class="footer"><div class="container footer-content"><div class="brand footer-brand"><span class="brand-icon">✿</span><span><strong>FlowerShop</strong><small>FLOWERS & LITTLE MOMENTS</small></span></div><p>Mỗi đóa hoa là một lời nhắn dịu dàng.</p><a href="{{ route('catalog.index') }}">Xem bộ sưu tập hoa <span>→</span></a></div><div class="footer-bottom">© {{ date('Y') }} FlowerShop</div></footer>
</body>
</html>
