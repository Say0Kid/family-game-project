<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(ProductRepository $productRepository, ArticleRepository $articleRepository): Response
    {
        // Récupérer les 4 derniers produits
        $latestProducts = $productRepository->createQueryBuilder('p')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults(4)
            ->getQuery()
            ->getResult();

        // Récupérer les 3 derniers articles publiés
        $latestArticles = $articleRepository->createQueryBuilder('a')
            ->where('a.isPublished = :published')
            ->setParameter('published', true)
            ->orderBy('a.createdAt', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        return $this->render('main/home.html.twig', [
            'latestProducts' => $latestProducts,
            'latestArticles' => $latestArticles,
        ]);
    }

    #[Route('/boutique', name: 'app_shop')]
    public function shop(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findBy([], ['createdAt' => 'DESC']);
        
        return $this->render('main/shop.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/blog', name: 'app_blog')]
    public function blog(ArticleRepository $articleRepository): Response
    {
        $articles = $articleRepository->findBy(
            ['isPublished' => true], 
            ['createdAt' => 'DESC']
        );
        
        return $this->render('main/blog.html.twig', [
            'articles' => $articles,
        ]);
    }

    #[Route('/produit/{slug}', name: 'app_product_detail')]
    public function productDetail(string $slug, ProductRepository $productRepository): Response
    {
        $product = $productRepository->findOneBy(['slug' => $slug]);
        
        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }
        
        return $this->render('main/product_detail.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/article/{slug}', name: 'app_article_detail')]
    public function articleDetail(string $slug, ArticleRepository $articleRepository): Response
    {
        $article = $articleRepository->findOneBy(['slug' => $slug, 'isPublished' => true]);
        
        if (!$article) {
            throw $this->createNotFoundException('Article non trouvé');
        }
        
        return $this->render('main/article_detail.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/mentions-legales', name: 'app_legal')]
    public function legal(): Response
    {
        return $this->render('main/legal.html.twig');
    }

    #[Route('/cgv', name: 'app_cgv')]
    public function cgv(): Response
    {
        return $this->render('main/cgv.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('main/contact.html.twig');
    }
}
