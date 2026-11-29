@extends('catalog.layout')

@section('title', trim($__env->yieldContent('admin-title', 'Quản trị hệ thống')) . ' | FlowerShop Admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<div class="container admin-shell">
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Menu quản trị">
            <div class="admin-sidebar-head">
                <div class="admin-eyebrow">Quản trị viên</div>
                <h2 class="admin-sidebar-title">FlowerShop Admin</h2>
            </div>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <span>Tổng quan</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                    <span>Danh mục hoa</span>
                </a>
                <a href="{{ route('admin.flowers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.flowers.*') ? 'is-active' : '' }}">
                    <span>Sản phẩm & Tồn kho</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                    <span>Đơn hàng hệ thống</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                    <span>Tài khoản & Nhân viên</span>
                </a>
            </nav>
        </aside>

        <section class="admin-main">
            @yield('admin-content')
        </section>
    </div>
</div>
@endsection
