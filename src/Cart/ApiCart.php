<?php

namespace App\Cart;

class ApiCart implements CartInterface
{
    public function add(CartItem $item, Cart $cart): Cart
    {
        dd('ApiCart::add called', $item, $cart);
        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        dd('ApiCart::remove called', $item, $cart);
        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        dd('ApiCart::getCart called', $identifier);
        return new Cart($identifier);
    }

    public function clearCart(string $identifier): void
    {
        dd('ApiCart::clearCart called', $identifier);
    }
}
