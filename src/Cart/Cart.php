<?php

namespace App\Cart;

class Cart
{
    private string $id;
    private \DateTimeInterface $createdAt;
    
    /**
     * @var CartItem[]
     */
    private array $cartItems = [];

    public function __construct(string $id)
    {
        $this->id = $id;
        $this->createdAt = new \DateTime(); // date de creation du panier
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * @return CartItem[]
     */
    public function getCartItems(): array
    {
        return $this->cartItems;
    }

    public function addCartItem(CartItem $item): self
    {
        $idProd = $item->getProduct()->getId();

        // on regarde si l'item est deja la
        if (array_key_exists($idProd, $this->cartItems)) {
            // on maj la qte
            $this->cartItems[$idProd]->addQuantity($item->getQuantity());
        } else {
            // sinon on le met direct
            $this->cartItems[$idProd] = $item;
        }

        return $this;
    }

    public function removeCartItem(CartItem $item): self
    {
        $idProd = $item->getProduct()->getId();
        
        // pour supprimer
        if (isset($this->cartItems[$idProd])) {
            unset($this->cartItems[$idProd]);
        }

        return $this;
    }

    public function total(): float
    {
        $totalPrix = 0.0;
        foreach ($this->cartItems as $cItem) {
            $totalPrix = $totalPrix + $cItem->getTotal();
        }
        return $totalPrix;
    }
}
