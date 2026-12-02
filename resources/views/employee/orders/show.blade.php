@extends('catalog.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('css/employee.css') }}">
<div class="container py-4 employee-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Chi tiết đơn hàng</h2>
            <p class="text-muted mb-0">
                {{ $order->order_code }}
            </p>
        </div>

        <a
            href="{{ route('employee.orders.index') }}"
            class="btn btn-outline-secondary"
        >
            Quay lại
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card mb-4">
                <div class="card-header">
                    <strong>Sản phẩm trong đơn</strong>
                </div>

                <div class="table-responsive">
                    <table class="table mb-0 align-middle">

                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        {{ $item->flower_name }}
                                    </td>

                                    <td class="text-nowrap">
                                        {{ number_format($item->unit_price, 0, ',', '.') }} đ
                                    </td>

                                    <td>
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="employee-total">
                                        {{ number_format($item->subtotal, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">
                                    Tổng cộng:
                                </th>

                                <th class="employee-total">
                                    {{ number_format($order->total, 0, ',', '.') }} đ
                                </th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <strong>Thông tin người nhận</strong>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Họ tên:</strong>
                        {{ $order->recipient_name }}
                    </p>

                    <p>
                        <strong>Số điện thoại:</strong>
                        {{ $order->phone }}
                    </p>

                    <p>
                        <strong>Địa chỉ:</strong>
                        {{ $order->address }}
                    </p>

                    <p class="mb-0">
                        <strong>Ghi chú:</strong>
                        {{ $order->note ?: 'Không có' }}
                    </p>

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card mb-4">
                <div class="card-header">
                    <strong>Xử lý đơn hàng</strong>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Trạng thái hiện tại:</strong><br>
                        {{ $order->statusLabel() }}
                    </p>

                    @if($order->status === \App\Models\Order::STATUS_PENDING)
                        <form
                            method="POST"
                            action="{{ route('employee.orders.status', $order) }}"
                            class="mb-3"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="{{ \App\Models\Order::STATUS_CONFIRMED }}">

                            <button type="submit" class="btn btn-primary w-100">
                                Xác nhận đơn
                            </button>
                        </form>
                    @elseif($order->status === \App\Models\Order::STATUS_CONFIRMED)
                        <form
                            method="POST"
                            action="{{ route('employee.orders.status', $order) }}"
                            class="mb-3"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="{{ \App\Models\Order::STATUS_PREPARING }}">

                            <button type="submit" class="btn btn-primary w-100">
                                Chuyển sang đang chuẩn bị
                            </button>
                        </form>
                    @elseif($order->status === \App\Models\Order::STATUS_PREPARING)
                        <form
                            method="POST"
                            action="{{ route('employee.orders.status', $order) }}"
                            class="mb-3"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="{{ \App\Models\Order::STATUS_SHIPPING }}">

                            <button type="submit" class="btn btn-primary w-100">
                                Chuyển sang đang giao
                            </button>
                        </form>
                    @elseif($order->status === \App\Models\Order::STATUS_SHIPPING)
                        <form
                            method="POST"
                            action="{{ route('employee.orders.status', $order) }}"
                            class="mb-3"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="{{ \App\Models\Order::STATUS_COMPLETED }}">

                            <button type="submit" class="btn btn-success w-100">
                                Hoàn thành đơn
                            </button>
                        </form>
                    @endif

                    @if(in_array($order->status, [
                        \App\Models\Order::STATUS_PENDING,
                        \App\Models\Order::STATUS_CONFIRMED,
                    ], true))

                        <hr>

                        <form
                            method="POST"
                            action="{{ route('employee.orders.cancel', $order) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <label class="form-label">
                                Lý do hủy đơn
                            </label>

                            <textarea
                                name="cancel_reason"
                                class="form-control mb-2"
                                rows="4"
                                required
                                placeholder="Nhập lý do hủy..."
                            ></textarea>

                            <button type="submit" class="btn btn-danger w-100">
                                Hủy đơn
                            </button>
                        </form>

                    @endif

                </div>
            </div>

        </div>

    </div>

</div>
@endsection
