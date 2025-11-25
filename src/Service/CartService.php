<?php

namespace App\Service;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CartService
{
    private SessionInterface $session;
    private const CART_KEY = 'cart';

    public function __construct(RequestStack $requestStack)
    {
        $this->session = $requestStack->getSession();
    }

    /**
     * Ajouter un produit au panier
     */
    public function addProduct(Product $product, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $productId = $product->getId();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        $this->session->set(self::CART_KEY, $cart);
    }

    /**
     * Supprimer un produit du panier
     */
    public function removeProduct(Product $product): void
    {
        $cart = $this->getCart();
        $productId = $product->getId();

        unset($cart[$productId]);
        $this->session->set(self::CART_KEY, $cart);
    }

    /**
     * Modifier la quantité d'un produit dans le panier
     */
    public function updateQuantity(Product $product, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeProduct($product);
            return;
        }

        $cart = $this->getCart();
        $productId = $product->getId();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            $this->session->set(self::CART_KEY, $cart);
        }
    }

    /**
     * Obtenir le contenu complet du panier
     */
    public function getCart(): array
    {
        return $this->session->get(self::CART_KEY, []);
    }

    /**
     * Obtenir le nombre total d'articles dans le panier
     */
    public function getItemCount(): int
    {
        $cart = $this->getCart();
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    /**
     * Calculer le total du panier
     */
    public function getTotal(): float
    {
        $cart = $this->getCart();
        $total = 0;

        foreach ($cart as $item) {
            // Les prix sont stockés en centimes, on divise par 100
            $total += ((float) $item['product']->getPrice() / 100) * $item['quantity'];
        }

        return $total;
    }

    /**
     * Vider le panier
     */
    public function clear(): void
    {
        $this->session->remove(self::CART_KEY);
    }

    /**
     * Vérifier si le panier est vide
     */
    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }
}