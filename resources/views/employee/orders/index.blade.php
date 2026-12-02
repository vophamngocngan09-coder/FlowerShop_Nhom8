@extends('catalog.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/employee.css') }}">
<div class="container py-4 employee-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Quản lý đơn hàng</h2>
            <p class="text-muted mb-0">Khu vực xử lý đơn hàng dành cho nhân viên</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('employee.orders.index') }}" class="card p-3 mb-4">
        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label">Tìm kiếm</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Mã đơn, tên người nhận, số điện thoại..."
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>

                    @foreach($statuses as $status)
                        <option
                            value="{{ $status }}"
                            @selected(request('status') === $status)
                        >
                            {{ \App\Models\Order::STATUS_LABELS[$status] ?? $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Tìm kiếm
                </button>
            </div>

        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle employee-table employee-orders-table">

                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Người nhận</th>
                            <th>Số điện thoại</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th class="text-end employee-actions-cell"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>
                                    <span class="employee-order-code">{{ $order->order_code }}</span>
                                </td>

                                <td class="employee-name-cell">
                                    {{ $order->recipient_name }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $order->phone }}
                                </td>

                                <td class="employee-total">
                                    {{ number_format($order->total, 0, ',', '.') }} đ
                                </td>

                                <td>
                                    <span class="employee-status employee-status-{{ strtolower($order->status) }}">{{ $order->statusLabel() }}</span>
                                </td>

                                <td class="employee-date-cell">
                                    {{ $order->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-end employee-actions-cell">
                                    <a
                                        href="{{ route('employee.orders.show', $order) }}"
                                        class="employee-detail-btn"
                                    >
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center employee-empty">
                                    Không tìm thấy đơn hàng.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if($orders->hasPages())
                <div class="p-3">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
