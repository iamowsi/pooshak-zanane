<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        $cart = $cartService->summary();

        return view('store.cart.index', compact('cart'));
    }

    public function store(Request $request, CartService $cartService): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $cartService->add(
                (int) $validated['product_id'],
                isset($validated['variant_id']) ? (int) $validated['variant_id'] : null,
                (int) ($validated['quantity'] ?? 1),
            );
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => collect($e->errors())->flatten()->first(),
                    'errors' => $e->errors(),
                ], 422);
            }

            throw $e;
        }

        if ($request->expectsJson()) {
            $summary = $cartService->summary();

            return response()->json([
                'ok' => true,
                'message' => 'محصول با موفقیت به سبد خرید اضافه شد.',
                'cart_count' => $summary['total_quantity'],
                'total_price' => $summary['total_price'],
                'formatted_total' => number_format($summary['total_price']).' تومان',
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'محصول با موفقیت به سبد خرید اضافه شد.');
    }

    public function update(Request $request, string $item, CartService $cartService): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        try {
            $result = $cartService->update($item, (int) $validated['quantity']);
        } catch (ValidationException $e) {
            $message = collect($e->errors())->flatten()->first();
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $message,
                    'cart_count' => $cartService->count(),
                ], 422);
            }

            return redirect()->route('cart.index')->with('error', $message);
        }

        if ($request->expectsJson()) {
            $summary = $cartService->summary();

            return response()->json([
                'ok' => true,
                'removed' => $result['removed'],
                'quantity' => $result['quantity'],
                'item_subtotal' => $result['item_subtotal'],
                'formatted_subtotal' => number_format($result['item_subtotal']).' تومان',
                'cart_count' => $summary['total_quantity'],
                'total_price' => $summary['total_price'],
                'formatted_total' => number_format($summary['total_price']).' تومان',
                'has_issues' => $summary['has_issues'],
                'message' => $result['removed'] ? 'محصول از سبد خرید حذف شد.' : 'تعداد محصول به‌روزرسانی شد.',
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', $result['removed'] ? 'محصول از سبد خرید حذف شد.' : 'سبد خرید به‌روزرسانی شد.');
    }

    public function destroy(Request $request, string $item, CartService $cartService): RedirectResponse|JsonResponse
    {
        $cartService->remove($item);

        if ($request->expectsJson()) {
            $summary = $cartService->summary();

            return response()->json([
                'ok' => true,
                'cart_count' => $summary['total_quantity'],
                'total_price' => $summary['total_price'],
                'formatted_total' => number_format($summary['total_price']).' تومان',
                'has_issues' => $summary['has_issues'],
                'message' => 'محصول از سبد خرید حذف شد.',
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'محصول از سبد خرید حذف شد.');
    }

    public function clear(CartService $cartService): RedirectResponse
    {
        $cartService->clear();

        return redirect()->route('cart.index')
            ->with('success', 'سبد خرید خالی شد.');
    }
}
