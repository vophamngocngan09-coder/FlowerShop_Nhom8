<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        $this->ensureGuestOrBuyer();

        return view('cart.index', [
            'summary' => $cart->detailedSummary(),
        ]);
    }

    public function store(AddToCartRequest $request, CartService $cart): RedirectResponse
    {
        $this->ensureGuestOrBuyer();

        $validated = $request->validated();
        $flower = $cart->add((int) $validated['flower_id'], (int) $validated['quantity']);

        return redirect()->back()
            ->with('success', "Đã thêm \"{$flower->name}\" vào giỏ hàng.");
    }

    public function update(UpdateCartRequest $request, int $flowerId, CartService $cart): RedirectResponse
    {
        $this->ensureGuestOrBuyer();

        $flower = $cart->update($flowerId, (int) $request->validated()['quantity']);

        return redirect()->route('cart.index')
            ->with('success', "Đã cập nhật số lượng cho \"{$flower->name}\".");
    }

    public function destroy(int $flowerId, CartService $cart): RedirectResponse
    {
        $this->ensureGuestOrBuyer();

        $cart->remove($flowerId);

        return redirect()->route('cart.index')
            ->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function clear(CartService $cart): RedirectResponse
    {
        $this->ensureGuestOrBuyer();

        $cart->clear();

        return redirect()->route('cart.index')
            ->with('success', 'Đã xóa toàn bộ giỏ hàng.');
    }

    private function ensureGuestOrBuyer(): void
    {
        $user = Auth::user();
        if ($user && ! $user->isBuyer()) {
            abort(403, 'Chỉ tài khoản Người mua mới được phép sử dụng giỏ hàng.');
        }
    }
}
