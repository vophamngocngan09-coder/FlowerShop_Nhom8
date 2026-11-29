<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request, CartService $cart): View|RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('warning', 'Giỏ hàng đang trống. Vui lòng chọn sản phẩm trước khi đặt hàng.');
        }

        $summary = $cart->detailedSummary();
        if ($summary['has_issues']) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Một số sản phẩm trong giỏ có thay đổi về tồn kho hoặc trạng thái kinh doanh. Vui lòng kiểm tra lại trước khi đặt hàng.']);
        }

        return view('checkout.create', [
            'summary' => $summary,
            'user' => $request->user(),
        ]);
    }

    public function store(CheckoutRequest $request, CartService $cart, OrderService $orderService): RedirectResponse
    {
        try {
            $order = $orderService->placeOrder(
                $request->user(),
                $request->validated(),
                $cart,
            );
        } catch (ValidationException $exception) {
            $errors = $exception->errors();
            if (array_key_exists('cart', $errors)) {
                return redirect()->route('cart.index')->withErrors($errors);
            }

            throw $exception;
        }

        return redirect()->route('orders.show', $order)
            ->with('success', "Đặt hàng thành công! Mã đơn hàng của bạn là {$order->order_code}.");
    }
}
