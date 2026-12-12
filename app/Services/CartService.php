<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function add(User $user, Product $product): bool
    {
        return DB::transaction(function () use ($user, $product): bool {
            User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $item = CartItem::query()
                ->where('user_id', $user->getKey())
                ->where('product_id', $product->getKey())
                ->lockForUpdate()
                ->first();

            if ($item !== null) {
                if ($item->quantity >= 99) {
                    return false;
                }

                $item->increment('quantity');

                return true;
            }

            $user->cartItems()->create([
                'product_id' => $product->getKey(),
                'quantity' => 1,
            ]);

            return true;
        });
    }
}
