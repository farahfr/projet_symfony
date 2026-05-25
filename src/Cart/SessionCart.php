<?php

namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    // la cle de ma session
    private const CLE_PANIER = 'mon_panier_sess';

    public function __construct(private RequestStack $reqStack)
    {
    }

    private function getMaSession()
    {
        return $this->reqStack->getSession();
    }

    public function add(CartItem $item, Cart $cart): Cart
    {
        $cart->addCartItem($item);
        // je sauvegarde le panier dans la session
        $this->getMaSession()->set(self::CLE_PANIER . '_' . $cart->getId(), $cart);
        
        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        $cart->removeCartItem($item);
        $this->getMaSession()->set(self::CLE_PANIER . '_' . $cart->getId(), $cart);
        
        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        $monPanier = $this->getMaSession()->get(self::CLE_PANIER . '_' . $identifier);
        
        // si c pas un objet Cart, je le cree
        if (!$monPanier instanceof Cart) {
            $monPanier = new Cart($identifier);
        }
        
        return $monPanier;
    }

    public function clearCart(string $identifier): void
    {
        $this->getMaSession()->remove(self::CLE_PANIER . '_' . $identifier);
    }
}
