<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    #[Route('/panier', name: 'app_cart')]
    public function index(CartService $cartService): Response
    {
        $cart = $cartService->getCart();
        $total = $cartService->getTotal();
        $itemCount = $cartService->getItemCount();

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
            'total' => $total,
            'itemCount' => $itemCount,
        ]);
    }

    #[Route('/panier/ajouter/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(Product $product, CartService $cartService, Request $request): JsonResponse
    {
        $quantity = (int) $request->request->get('quantity', 1);
        
        if ($quantity < 1) {
            return new JsonResponse(['success' => false, 'message' => 'Quantité invalide'], 400);
        }

        if ($product->getStock() < $quantity) {
            return new JsonResponse(['success' => false, 'message' => 'Stock insuffisant'], 400);
        }

        $cartService->addProduct($product, $quantity);

        return new JsonResponse([
            'success' => true,
            'message' => 'Produit ajouté au panier',
            'itemCount' => $cartService->getItemCount(),
            'total' => $cartService->getTotal()
        ]);
    }

    #[Route('/panier/supprimer/{id}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(Product $product, CartService $cartService): JsonResponse
    {
        $cartService->removeProduct($product);

        return new JsonResponse([
            'success' => true,
            'message' => 'Produit supprimé du panier',
            'itemCount' => $cartService->getItemCount(),
            'total' => $cartService->getTotal()
        ]);
    }

    #[Route('/panier/modifier/{id}', name: 'app_cart_update', methods: ['POST'])]
    public function update(Product $product, CartService $cartService, Request $request): JsonResponse
    {
        $quantity = (int) $request->request->get('quantity', 0);

        if ($quantity < 0) {
            return new JsonResponse(['success' => false, 'message' => 'Quantité invalide'], 400);
        }

        if ($quantity > $product->getStock()) {
            return new JsonResponse(['success' => false, 'message' => 'Stock insuffisant'], 400);
        }

        $cartService->updateQuantity($product, $quantity);

        return new JsonResponse([
            'success' => true,
            'message' => 'Quantité mise à jour',
            'itemCount' => $cartService->getItemCount(),
            'total' => $cartService->getTotal()
        ]);
    }

    #[Route('/panier/vider', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(CartService $cartService): JsonResponse
    {
        $cartService->clear();

        return new JsonResponse([
            'success' => true,
            'message' => 'Panier vidé',
            'itemCount' => 0,
            'total' => 0
        ]);
    }

    #[Route('/panier/count', name: 'app_cart_count', methods: ['GET'])]
    public function count(CartService $cartService): JsonResponse
    {
        return new JsonResponse([
            'count' => $cartService->getItemCount()
        ]);
    }
}
