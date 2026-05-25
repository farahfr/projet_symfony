<?php

namespace App\Cart;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $strategy
    ) {
    }

    public function handle(Cart $cart, ?CartInterface $strategy = null): Cart
    {
        $strategyToUse = $strategy ?? $this->strategy;
        // In a real scenario, this might process the cart through an API or database.
        return $cart;
    }

    public function getCart(string $identifier = 'default'): Cart
    {
        return $this->strategy->getCart($identifier);
    }

    public function add(CartItem $item, Cart $cart): Cart
    {
        return $this->strategy->add($item, $cart);
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        return $this->strategy->remove($item, $cart);
    }

    public function clear(string $identifier = 'default'): void
    {
        $this->strategy->clearCart($identifier);
    }
}
