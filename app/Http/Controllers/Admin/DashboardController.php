<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::query()->count(),
            'active_products' => Product::query()->where('is_active', true)->count(),
            'total_categories' => Category::query()->count(),
            'total_users' => User::query()->where('role', User::ROLE_CUSTOMER)->count(),
            'total_orders' => Order::query()->count(),
            'pending_orders' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
            'total_sales' => (int) Order::query()
                ->whereIn('status', [Order::STATUS_PAID, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
                ->sum('total_price'),
        ];

        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = Product::query()
            ->with(['category', 'variants'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockVariants = ProductVariant::query()
            ->with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentProducts', 'lowStockVariants'));
    }
}
