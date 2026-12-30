<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public const SESSION_KEY = 'rachel_cart';

    /**
     * Build a canonical item key from product and optional variant IDs.
     */
    public static function makeKey(int $productId, ?int $variantId = null): string
    {
        return $productId.'-'.($variantId ?? 0);
    }

    /**
     * Parse a canonical cart item key into [productId, variantId|null].
     *
     * @return array{0:int, 1:int|null}|null
     */
    public static function parseKey(string $key): ?array
    {
        if (! preg_match('/^(\d+)-(\d+)$/', $key, $matches)) {
            return null;
        }

        $productId = (int) $matches[1];
        $variantId = (int) $matches[2];

        return [$productId, $variantId > 0 ? $variantId : null];
    }

    /**
     * Total quantity of items currently in the active cart (DB for auth users, session for guests).
     */
    public function count(): int
    {
        if (Auth::check()) {
            return (int) Cart::query()
                ->where('user_id', Auth::id())
                ->sum('quantity');
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if (! is_array($sessionCart)) {
            return 0;
        }

        return (int) array_sum(array_map(fn ($qty) => max(0, (int) $qty), $sessionCart));
    }

    /**
     * Return structured cart snapshot with live product pricing and stock checks.
     *
     * @return array{
     *     items: Collection<int, array<string, mixed>>,
     *     total_quantity: int,
     *     total_price: int,
     *     has_issues: bool
     * }
     */
    public function summary(): array
    {
        $rawItems = $this->rawEntries();

        if ($rawItems === []) {
            return [
                'items' => collect(),
                'total_quantity' => 0,
                'total_price' => 0,
                'has_issues' => false,
            ];
        }

        $productIds = array_values(array_unique(array_column($rawItems, 'product_id')));
        $products = Product::query()
            ->with(['category', 'variants'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = collect();
        $totalQuantity = 0;
        $totalPrice = 0;
        $hasIssues = false;

        foreach ($rawItems as $entry) {
            /** @var Product|null $product */
            $product = $products->get($entry['product_id']);
            if (! $product) {
                $this->remove(self::makeKey($entry['product_id'], $entry['variant_id']));
                continue;
            }

            $variant = null;
            $hasVariants = $product->variants->isNotEmpty();
            $availableStock = null;
            $stockIssue = null;

            if (! $product->is_active) {
                $stockIssue = 'این محصول در حال حاضر غیرفعال است.';
                $hasIssues = true;
            }

            if ($entry['variant_id'] !== null) {
                /** @var ProductVariant|null $variant */
                $variant = $product->variants->firstWhere('id', $entry['variant_id']);
                if (! $variant) {
                    $stockIssue = 'تنوع انتخاب‌شده دیگر موجود نیست.';
                    $hasIssues = true;
                    $availableStock = 0;
                } else {
                    $availableStock = (int) $variant->stock;
                    if ($availableStock < $entry['quantity']) {
                        $stockIssue = $availableStock === 0
                            ? 'این رنگ و سایز ناموجود شده است.'
                            : "موجودی فعلی فقط {$availableStock} عدد است.";
                        $hasIssues = true;
                    }
                }
            } elseif ($hasVariants) {
                $stockIssue = 'لطفاً رنگ و سایز این محصول را دوباره انتخاب کنید.';
                $hasIssues = true;
                $availableStock = 0;
            }

            $quantity = max(1, (int) $entry['quantity']);
            $unitPrice = (int) $product->price;
            $subtotal = $unitPrice * $quantity;

            $totalQuantity += $quantity;
            $totalPrice += $subtotal;

            $items->push([
                'key' => self::makeKey($product->id, $entry['variant_id']),
                'product' => $product,
                'variant' => $variant,
                'product_id' => $product->id,
                'variant_id' => $entry['variant_id'],
                'color' => $variant?->color,
                'size' => $variant?->size,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'available_stock' => $availableStock,
                'has_variants' => $hasVariants,
                'subtotal' => $subtotal,
                'stock_issue' => $stockIssue,
            ]);
        }

        return [
            'items' => $items,
            'total_quantity' => $totalQuantity,
            'total_price' => $totalPrice,
            'has_issues' => $hasIssues,
        ];
    }

    /**
     * Add a product/variant quantity to the cart, enforcing live stock limits.
     */
    public function add(int $productId, ?int $variantId, int $quantity): void
    {
        $product = Product::query()->with('variants')->where('is_active', true)->find($productId);
        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' => 'محصول انتخاب‌شده در دسترس نیست.',
            ]);
        }

        $quantity = max(1, min(99, $quantity));
        $hasVariants = $product->variants->isNotEmpty();
        $variant = null;

        if ($hasVariants) {
            if ($variantId === null) {
                throw ValidationException::withMessages([
                    'variant_id' => 'لطفاً رنگ و سایز مورد نظر خود را انتخاب کنید.',
                ]);
            }
            $variant = $product->variants->firstWhere('id', $variantId);
            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'تنوع انتخاب‌شده برای این محصول معتبر نیست.',
                ]);
            }
        } else {
            $variantId = null;
        }

        $existingQty = $this->currentQuantity($product->id, $variantId);
        $newQty = $existingQty + $quantity;

        if ($variant && $newQty > $variant->stock) {
            $remaining = max(0, $variant->stock - $existingQty);
            throw ValidationException::withMessages([
                'quantity' => $remaining > 0
                    ? "با توجه به اقلام داخل سبد، حداکثر {$remaining} عدد دیگر از این رنگ و سایز قابل افزودن است."
                    : 'موجودی این رنگ و سایز به پایان رسیده است.',
            ]);
        }

        if ($newQty > 99) {
            $newQty = 99;
        }

        $this->setQuantity($product->id, $variantId, $newQty);
    }

    /**
     * Update cart item quantity directly.
     *
     * @return array{removed: bool, quantity: int, item_subtotal: int}
     */
    public function update(string $key, int $quantity): array
    {
        $parsed = self::parseKey($key);
        if ($parsed === null) {
            throw ValidationException::withMessages(['quantity' => 'آیتم سبد خرید معتبر نیست.']);
        }

        [$productId, $variantId] = $parsed;

        if ($quantity <= 0) {
            $this->remove($key);

            return ['removed' => true, 'quantity' => 0, 'item_subtotal' => 0];
        }

        $product = Product::query()->with('variants')->find($productId);
        if (! $product || ! $product->is_active) {
            $this->remove($key);

            return ['removed' => true, 'quantity' => 0, 'item_subtotal' => 0];
        }

        $quantity = min(99, $quantity);
        if ($variantId !== null) {
            $variant = $product->variants->firstWhere('id', $variantId);
            if (! $variant || $variant->stock <= 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'این رنگ و سایز در حال حاضر ناموجود است.',
                ]);
            }
            if ($quantity > $variant->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "موجودی این رنگ و سایز فقط {$variant->stock} عدد است.",
                ]);
            }
        }

        $this->setQuantity($productId, $variantId, $quantity);

        return [
            'removed' => false,
            'quantity' => $quantity,
            'item_subtotal' => (int) $product->price * $quantity,
        ];
    }

    public function remove(string $key): void
    {
        $parsed = self::parseKey($key);
        if ($parsed === null) {
            return;
        }

        [$productId, $variantId] = $parsed;

        if (Auth::check()) {
            Cart::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->when(
                    $variantId !== null,
                    fn ($q) => $q->where('variant_id', $variantId),
                    fn ($q) => $q->whereNull('variant_id')
                )
                ->delete();

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if (is_array($sessionCart)) {
            unset($sessionCart[$key]);
            session([self::SESSION_KEY => $sessionCart]);
        }
    }

    public function clear(): void
    {
        if (Auth::check()) {
            Cart::query()->where('user_id', Auth::id())->delete();

            return;
        }

        session()->forget(self::SESSION_KEY);
    }

    /**
     * Snapshot guest cart items before session regeneration.
     *
     * @return array<string, int>
     */
    public function pullSessionSnapshot(): array
    {
        $raw = session(self::SESSION_KEY, []);
        if (! is_array($raw)) {
            return [];
        }

        $snapshot = [];
        foreach ($raw as $key => $qty) {
            $parsed = self::parseKey((string) $key);
            $intQty = (int) $qty;
            if ($parsed !== null && $intQty > 0) {
                $snapshot[(string) $key] = min(99, $intQty);
            }
        }

        session()->forget(self::SESSION_KEY);

        return $snapshot;
    }

    /**
     * Merge guest session snapshot into the authenticated user's DB cart.
     *
     * @param  array<string, int>  $snapshot
     */
    public function mergeSnapshotIntoUser(User $user, array $snapshot): void
    {
        if ($snapshot === []) {
            return;
        }

        foreach ($snapshot as $key => $qty) {
            $parsed = self::parseKey($key);
            if ($parsed === null) {
                continue;
            }

            [$productId, $variantId] = $parsed;
            $product = Product::query()->with('variants')->where('is_active', true)->find($productId);
            if (! $product) {
                continue;
            }

            $maxAllowed = 99;
            if ($product->variants->isNotEmpty()) {
                if ($variantId === null) {
                    continue;
                }
                $variant = $product->variants->firstWhere('id', $variantId);
                if (! $variant || $variant->stock <= 0) {
                    continue;
                }
                $maxAllowed = min(99, (int) $variant->stock);
            } else {
                $variantId = null;
            }

            $cartRow = Cart::query()
                ->where('user_id', $user->id)
                ->where('product_id', $productId)
                ->when(
                    $variantId !== null,
                    fn ($q) => $q->where('variant_id', $variantId),
                    fn ($q) => $q->whereNull('variant_id')
                )
                ->first();

            if ($cartRow) {
                $cartRow->update([
                    'quantity' => min($maxAllowed, (int) $cartRow->quantity + $qty),
                ]);
            } else {
                Cart::query()->create([
                    'user_id' => $user->id,
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'quantity' => min($maxAllowed, $qty),
                ]);
            }
        }
    }

    /**
     * @return array<int, array{product_id:int, variant_id:int|null, quantity:int}>
     */
    private function rawEntries(): array
    {
        if (Auth::check()) {
            return Cart::query()
                ->where('user_id', Auth::id())
                ->orderBy('id')
                ->get()
                ->map(fn (Cart $row) => [
                    'product_id' => (int) $row->product_id,
                    'variant_id' => $row->variant_id !== null ? (int) $row->variant_id : null,
                    'quantity' => (int) $row->quantity,
                ])
                ->all();
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if (! is_array($sessionCart)) {
            return [];
        }

        $entries = [];
        foreach ($sessionCart as $key => $qty) {
            $parsed = self::parseKey((string) $key);
            if ($parsed === null || (int) $qty <= 0) {
                continue;
            }
            $entries[] = [
                'product_id' => $parsed[0],
                'variant_id' => $parsed[1],
                'quantity' => (int) $qty,
            ];
        }

        return $entries;
    }

    private function currentQuantity(int $productId, ?int $variantId): int
    {
        if (Auth::check()) {
            return (int) Cart::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->when(
                    $variantId !== null,
                    fn ($q) => $q->where('variant_id', $variantId),
                    fn ($q) => $q->whereNull('variant_id')
                )
                ->value('quantity');
        }

        $sessionCart = session(self::SESSION_KEY, []);
        $key = self::makeKey($productId, $variantId);

        return is_array($sessionCart) ? max(0, (int) ($sessionCart[$key] ?? 0)) : 0;
    }

    private function setQuantity(int $productId, ?int $variantId, int $quantity): void
    {
        if (Auth::check()) {
            $existing = Cart::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->when(
                    $variantId !== null,
                    fn ($q) => $q->where('variant_id', $variantId),
                    fn ($q) => $q->whereNull('variant_id')
                )
                ->first();

            if ($existing) {
                $existing->update(['quantity' => $quantity]);
            } else {
                Cart::query()->create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'quantity' => $quantity,
                ]);
            }

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if (! is_array($sessionCart)) {
            $sessionCart = [];
        }
        $sessionCart[self::makeKey($productId, $variantId)] = $quantity;
        session([self::SESSION_KEY => $sessionCart]);
    }
}
