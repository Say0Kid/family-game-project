<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\Article;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // Créer un utilisateur admin/auteur
        $user = new User();
        $user->setEmail('admin@familygame.com');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'admin123'));
        $manager->persist($user);

        // Créer des catégories
        $category1 = new Category();
        $category1->setName('Jeux de société');
        $category1->setSlug('jeux-de-societe');
        $manager->persist($category1);

        $category2 = new Category();
        $category2->setName('Jeux de cartes');
        $category2->setSlug('jeux-de-cartes');
        $manager->persist($category2);

        $category3 = new Category();
        $category3->setName('Jeux éducatifs');
        $category3->setSlug('jeux-educatifs');
        $manager->persist($category3);

        // Créer des produits
        $products = [
            [
                'name' => 'Monopoly Classic',
                'slug' => 'monopoly-classic',
                'description' => 'Le jeu de société le plus célèbre au monde ! Achetez, vendez et échangez des propriétés pour devenir le joueur le plus riche.',
                'price' => '29.99',
                'stock' => 15,
                'category' => $category1
            ],
            [
                'name' => 'Scrabble Deluxe',
                'slug' => 'scrabble-deluxe',
                'description' => 'Le jeu de lettres incontournable ! Formez des mots pour marquer des points et développer votre vocabulaire.',
                'price' => '34.99',
                'stock' => 12,
                'category' => $category1
            ],
            [
                'name' => 'UNO Family Fun',
                'slug' => 'uno-family-fun',
                'description' => 'Le jeu de cartes familial par excellence ! Simple à apprendre, impossible à maîtriser complètement.',
                'price' => '12.99',
                'stock' => 25,
                'category' => $category2
            ],
            [
                'name' => 'Puzzle ABC 123',
                'slug' => 'puzzle-abc-123',
                'description' => 'Puzzle éducatif pour apprendre l\'alphabet et les chiffres en s\'amusant. Parfait pour les enfants de 3 à 6 ans.',
                'price' => '19.99',
                'stock' => 20,
                'category' => $category3
            ],
            [
                'name' => 'Catan Explorateurs',
                'slug' => 'catan-explorateurs',
                'description' => 'Explorez et colonisez l\'île de Catan ! Un jeu de stratégie passionnant pour toute la famille.',
                'price' => '45.99',
                'stock' => 8,
                'category' => $category1
            ],
            [
                'name' => 'Jeu de Mémoire Magique',
                'slug' => 'jeu-memoire-magique',
                'description' => 'Développez votre mémoire avec ce jeu captivant ! Retournez les cartes et retrouvez les paires.',
                'price' => '15.99',
                'stock' => 18,
                'category' => $category3
            ]
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData['name']);
            $product->setSlug($productData['slug']);
            $product->setDescription($productData['description']);
            $product->setPrice($productData['price']);
            $product->setStock($productData['stock']);
            $product->setCategory($productData['category']);
            $manager->persist($product);
        }

        // Créer des articles de blog
        $articles = [
            [
                'title' => '10 Conseils pour choisir le jeu parfait',
                'slug' => '10-conseils-choisir-jeu-parfait',
                'content' => 'Choisir le bon jeu de société peut sembler difficile avec tant d\'options disponibles. Voici nos 10 conseils d\'experts pour vous aider à faire le bon choix pour votre famille et vos amis. Tout d\'abord, considérez l\'âge des joueurs...'
            ],
            [
                'title' => 'Les bienfaits des jeux de société en famille',
                'slug' => 'bienfaits-jeux-societe-famille',
                'content' => 'Les jeux de société ne sont pas seulement amusants, ils offrent de nombreux avantages pour le développement social et cognitif. Découvrez pourquoi jouer ensemble renforce les liens familiaux et stimule l\'apprentissage...'
            ],
            [
                'title' => 'Guide des jeux éducatifs par âge',
                'slug' => 'guide-jeux-educatifs-par-age',
                'content' => 'Quel jeu éducatif choisir selon l\'âge de votre enfant ? Notre guide complet vous aide à faire le bon choix pour stimuler l\'apprentissage tout en s\'amusant. De 2 à 12 ans, découvrez nos recommandations...'
            ],
            [
                'title' => 'Organiser une soirée jeux réussie',
                'slug' => 'organiser-soiree-jeux-reussie',
                'content' => 'Comment organiser une soirée jeux mémorable ? Nos conseils et astuces pour créer l\'ambiance parfaite et choisir les bons jeux selon le nombre de joueurs et leurs préférences...'
            ]
        ];

        foreach ($articles as $articleData) {
            $article = new Article();
            $article->setTitle($articleData['title']);
            $article->setSlug($articleData['slug']);
            $article->setContent($articleData['content']);
            $article->setAuthor($user);
            $article->setIsPublished(true);
            $manager->persist($article);
        }

        $manager->flush();
    }
}
