<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(CartService $cartService): View|RedirectResponse
    {
        $cart = $cartService->summary();

        if ($cart['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'سبد خرید شما خالی است. ابتدا محصولی به سبد خرید اضافه کنید.');
        }

        if ($cart['has_issues']) {
            return redirect()->route('cart.index')
                ->with('error', 'موجودی یا وضعیت برخی اقلام سبد خرید تغییر کرده است. لطفاً پیش از تسویه حساب آن را اصلاح کنید.');
        }

        return view('store.checkout.index', compact('cart'));
    }

    public function store(Request $request, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(['cod', 'online_demo'])],
            'save_profile' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($user, $validated) {
            $cartRows = Cart::query()
                ->where('user_id', $user->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($cartRows->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'سبد خرید شما خالی است.',
                ]);
            }

            $totalPrice = 0;
            $itemsToInsert = [];

            foreach ($cartRows as $row) {
                $product = Product::query()->withCount('variants')->find($row->product_id);
                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'یکی از محصولات سبد خرید دیگر در دسترس نیست.',
                    ]);
                }

                $color = null;
                $size = null;

                if ($row->variant_id !== null) {
                    $variant = ProductVariant::query()
                        ->where('id', $row->variant_id)
                        ->where('product_id', $product->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $variant || $variant->stock < $row->quantity) {
                        $label = $product->name.($variant ? " ({$variant->color} / {$variant->size})" : '');
                        throw ValidationException::withMessages([
                            'cart' => "موجودی محصول «{$label}» برای تعداد درخواستی کافی نیست.",
                        ]);
                    }

                    $variant->decrement('stock', $row->quantity);
                    $color = $variant->color;
                    $size = $variant->size;
                } elseif ($product->variants_count > 0) {
                    throw ValidationException::withMessages([
                        'cart' => "لطفاً رنگ و سایز محصول «{$product->name}» را دوباره انتخاب کنید.",
                    ]);
                }

                $unitPrice = (int) $product->price;
                $totalPrice += $unitPrice * (int) $row->quantity;

                $itemsToInsert[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'color' => $color,
                    'size' => $size,
                    'quantity' => (int) $row->quantity,
                    'price' => $unitPrice,
                ];
            }

            $status = $validated['payment_method'] === 'online_demo'
                ? Order::STATUS_PAID
                : Order::STATUS_PENDING;

            $order = Order::query()->create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => $status,
                'shipping_address' => $validated['shipping_address'],
                'phone' => $validated['phone'],
            ]);

            $order->items()->createMany($itemsToInsert);

            Cart::query()->where('user_id', $user->id)->delete();

            if (! empty($validated['save_profile'])) {
                $user->update([
                    'phone' => $validated['phone'],
                    'address' => $validated['shipping_address'],
                ]);
            }

            return $order;
        });

        unset($cartService);

        $message = $order->status === Order::STATUS_PAID
            ? 'سفارش #'.$order->id.' با پرداخت دمو موفق ثبت شد و در حال آماده‌سازی است.'
            : 'سفارش #'.$order->id.' با موفقیت ثبت شد (پرداخت در محل).';

        return redirect()->route('profile.orders.show', $order)
            ->with('success', $message);
    }
}
