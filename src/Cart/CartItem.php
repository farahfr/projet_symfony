<?php

namespace App\Cart;

use App\Entity\Product;

class CartItem
{
    private ?int $id = null;
    private Product $product;
    private float $price;
    private int $quantity;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): self
    {
        $this->product = $product;
        $this->price = (float) $product->getPrice(); // Set price from product automatically
        return $this;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): self
    {
        $this->price = $price;
        return $this;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function addQuantity(int $quantity): self
    {
        $this->quantity += $quantity;
        return $this;
    }

    public function getTotal(): float
    {
        return $this->price * $this->quantity;
    }
}
