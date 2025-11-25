<?php

namespace App\Controller;

use App\Repository\OrderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(OrderRepository $orderRepository): Response
    {
        $user = $this->getUser();
        
        // Récupérer les commandes de l'utilisateur
        $orders = $orderRepository->findBy(
            ['user' => $user],
            ['createdAt' => 'DESC']
        );

        // Calculer les statistiques
        $totalOrders = count($orders);
        $totalSpent = 0;
        $pendingOrders = 0;
        $completedOrders = 0;

        foreach ($orders as $order) {
            $totalSpent += (float) $order->getTotalAmount();
            if ($order->getStatus() === 'pending') {
                $pendingOrders++;
            } elseif ($order->getStatus() === 'completed') {
                $completedOrders++;
            }
        }

        return $this->render('dashboard/index.html.twig', [
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'totalSpent' => $totalSpent,
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
        ]);
    }

    #[Route('/dashboard/commande/{reference}', name: 'app_dashboard_order')]
    public function orderDetail(string $reference, OrderRepository $orderRepository): Response
    {
        $user = $this->getUser();
        $order = $orderRepository->findOneBy(['reference' => $reference, 'user' => $user]);

        if (!$order) {
            throw $this->createNotFoundException('Commande non trouvée');
        }

        return $this->render('dashboard/order_detail.html.twig', [
            'order' => $order,
        ]);
    }
}
