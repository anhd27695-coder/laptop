<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\FlashSaleProduct;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventoryReservationService
{
    public function reserveForCheckout(int $userId, Collection $cartItems, int $ttlMinutes = 10): Collection
    {
        return DB::transaction(function () use ($userId, $cartItems, $ttlMinutes) {
            $expiresAt = now()->addMinutes($ttlMinutes);
            $reservations = collect();

            // Multi-tab friendly: if there are existing active reservations matching the current cart,
            // just extend TTL instead of releasing + creating again.
            $existing = Reservation::where('user_id', $userId)
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->get();

            if ($existing->isNotEmpty() && $this->cartMatchesReservations($cartItems, $existing)) {
                foreach ($existing as $res) {
                    $res->update(['expires_at' => $expiresAt]);
                }
                return $existing;
            }

            $this->releaseReservationsLocked($existing, 'released');

            /** @var CartItem $item */
            foreach ($cartItems as $item) {
                $qty = (int) $item->quantity;
                if ($qty <= 0) {
                    continue;
                }

                if ($item->flash_sale_id) {
                    $fsp = FlashSaleProduct::where('flash_sale_id', $item->flash_sale_id)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$fsp) {
                        throw new \RuntimeException('Sản phẩm Flash Sale không hợp lệ.');
                    }

                    if ($fsp->remaining_stock < $qty) {
                        throw new \RuntimeException('Số lượng Flash Sale không đủ để giữ hàng.');
                    }

                    $fsp->increment('reserved_quantity', $qty);

                    $reservation = Reservation::create([
                        'user_id' => $userId,
                        'cart_item_id' => $item->id,
                        'product_id' => $item->product_id,
                        'flash_sale_id' => $item->flash_sale_id,
                        'quantity' => $qty,
                        'status' => 'active',
                        'expires_at' => $expiresAt,
                    ]);

                    $reservations->push($reservation);
                    continue;
                }

                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if (!$product) {
                    throw new \RuntimeException('Sản phẩm không tồn tại.');
                }

                if ($product->available_stock < $qty) {
                    throw new \RuntimeException('Số lượng tồn kho không đủ để giữ hàng.');
                }

                $product->increment('reserved_stock', $qty);

                $reservation = Reservation::create([
                    'user_id' => $userId,
                    'cart_item_id' => $item->id,
                    'product_id' => $item->product_id,
                    'quantity' => $qty,
                    'status' => 'active',
                    'expires_at' => $expiresAt,
                ]);

                $reservations->push($reservation);
            }

            return $reservations;
        }, 3);
    }

    public function attachToOrder(int $userId, Order $order, Collection $cartItems, int $ttlMinutes = 10): void
    {
        DB::transaction(function () use ($userId, $order, $cartItems, $ttlMinutes) {
            $expiresAt = now()->addMinutes($ttlMinutes);

            /** @var CartItem $item */
            foreach ($cartItems as $item) {
                $reservation = Reservation::where('user_id', $userId)
                    ->where('cart_item_id', $item->id)
                    ->where('status', 'active')
                    ->where('expires_at', '>', now())
                    ->lockForUpdate()
                    ->first();

                if (!$reservation) {
                    throw new \RuntimeException('Giữ hàng đã hết hạn hoặc không tồn tại. Vui lòng tải lại trang thanh toán.');
                }

                if ((int) $reservation->quantity !== (int) $item->quantity) {
                    throw new \RuntimeException('Số lượng giữ hàng không khớp giỏ hàng. Vui lòng tải lại trang thanh toán.');
                }

                $reservation->update([
                    'order_id' => $order->id,
                    'status' => 'attached',
                    'expires_at' => $expiresAt,
                ]);
            }
        }, 3);
    }

    public function confirmOrderReservations(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $reservations = Reservation::where('order_id', $order->id)
                ->whereIn('status', ['attached', 'active'])
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->get();

            if ($reservations->isEmpty()) {
                throw new \RuntimeException('Không tìm thấy giữ hàng cho đơn. Vui lòng tạo lại đơn hàng.');
            }

            foreach ($reservations as $res) {
                $qty = (int) $res->quantity;

                if ($res->flash_sale_id) {
                    $fsp = FlashSaleProduct::where('flash_sale_id', $res->flash_sale_id)
                        ->where('product_id', $res->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$fsp || (int) $fsp->reserved_quantity < $qty) {
                        throw new \RuntimeException('Giữ hàng Flash Sale không hợp lệ.');
                    }

                    $product = Product::whereKey($res->product_id)->lockForUpdate()->first();
                    if (!$product || (int) $product->stock < $qty) {
                        throw new \RuntimeException('Tồn kho sản phẩm không đủ để xác nhận đơn.');
                    }

                    // Consume actual stock + mark flash sold, release reserved
                    $product->decrement('stock', $qty);
                    $fsp->increment('sold_quantity', $qty);
                    $fsp->decrement('reserved_quantity', $qty);

                    $res->update(['status' => 'confirmed']);
                    continue;
                }

                $product = Product::whereKey($res->product_id)->lockForUpdate()->first();
                if (!$product) {
                    throw new \RuntimeException('Sản phẩm không tồn tại.');
                }

                if ((int) $product->reserved_stock < $qty) {
                    throw new \RuntimeException('Giữ hàng không hợp lệ.');
                }

                if ((int) $product->stock < $qty) {
                    throw new \RuntimeException('Tồn kho sản phẩm không đủ để xác nhận đơn.');
                }

                $product->decrement('stock', $qty);
                $product->decrement('reserved_stock', $qty);
                $res->update(['status' => 'confirmed']);
            }
        }, 3);
    }

    public function releaseOrderReservations(Order $order, string $finalStatus = 'released'): void
    {
        DB::transaction(function () use ($order, $finalStatus) {
            $reservations = Reservation::where('order_id', $order->id)
                ->whereIn('status', ['active', 'attached'])
                ->lockForUpdate()
                ->get();

            foreach ($reservations as $res) {
                $this->releaseReservationLocked($res, $finalStatus);
            }
        }, 3);
    }

    public function expireReservations(Carbon $now = null, int $chunkSize = 200): int
    {
        $now = $now ?: now();
        $expiredCount = 0;

        Reservation::whereIn('status', ['active', 'attached'])
            ->where('expires_at', '<=', $now)
            ->orderBy('id')
            ->chunkById($chunkSize, function ($chunk) use (&$expiredCount) {
                DB::transaction(function () use ($chunk, &$expiredCount) {
                    foreach ($chunk as $res) {
                        $res = Reservation::whereKey($res->id)->lockForUpdate()->first();
                        if (!$res || !in_array($res->status, ['active', 'attached'], true) || $res->expires_at > now()) {
                            continue;
                        }
                        $this->releaseReservationLocked($res, 'expired');
                        $expiredCount++;
                    }
                }, 3);
            });

        return $expiredCount;
    }

    private function releaseActiveForUser(int $userId): void
    {
        $reservations = Reservation::where('user_id', $userId)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->lockForUpdate()
            ->get();

        $this->releaseReservationsLocked($reservations, 'released');
    }

    private function cartMatchesReservations(Collection $cartItems, Collection $reservations): bool
    {
        $cartKey = $cartItems->map(function (CartItem $i) {
            return [
                'cart_item_id' => (int) $i->id,
                'product_id' => (int) $i->product_id,
                'flash_sale_id' => $i->flash_sale_id ? (int) $i->flash_sale_id : null,
                'quantity' => (int) $i->quantity,
            ];
        })->sortBy('cart_item_id')->values()->toJson();

        $resKey = $reservations->map(function (Reservation $r) {
            return [
                'cart_item_id' => (int) $r->cart_item_id,
                'product_id' => (int) $r->product_id,
                'flash_sale_id' => $r->flash_sale_id ? (int) $r->flash_sale_id : null,
                'quantity' => (int) $r->quantity,
            ];
        })->sortBy('cart_item_id')->values()->toJson();

        return $cartKey === $resKey;
    }

    private function releaseReservationsLocked(Collection $reservations, string $finalStatus): void
    {
        foreach ($reservations as $res) {
            $this->releaseReservationLocked($res, $finalStatus);
        }
    }

    private function releaseReservationLocked(Reservation $res, string $finalStatus): void
    {
        $qty = (int) $res->quantity;
        if ($qty <= 0) {
            $res->update(['status' => $finalStatus]);
            return;
        }

        if ($res->flash_sale_id) {
            $fsp = FlashSaleProduct::where('flash_sale_id', $res->flash_sale_id)
                ->where('product_id', $res->product_id)
                ->lockForUpdate()
                ->first();

            if ($fsp && (int) $fsp->reserved_quantity >= $qty) {
                $fsp->decrement('reserved_quantity', $qty);
            }

            $res->update(['status' => $finalStatus]);
            return;
        }

        $product = Product::whereKey($res->product_id)->lockForUpdate()->first();
        if ($product && (int) $product->reserved_stock >= $qty) {
            $product->decrement('reserved_stock', $qty);
        }

        $res->update(['status' => $finalStatus]);
    }
}

