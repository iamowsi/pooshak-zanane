<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $orders = $user->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('store.profile.index', compact('user', 'orders'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('profile.index')
            ->with('success', 'اطلاعات حساب کاربری شما با موفقیت ذخیره شد.');
    }

    public function showOrder(Request $request, Order $order): View
    {
        abort_if(
            $order->user_id !== $request->user()->id && ! $request->user()->isAdmin(),
            403,
            'شما اجازه مشاهده جزئیات این سفارش را ندارید.'
        );

        $order->load(['items.product', 'user']);

        return view('store.profile.order-show', compact('order'));
    }
}
