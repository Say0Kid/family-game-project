<?php

namespace App\Command;

use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-article-slugs',
    description: 'Generate slugs for articles that don\'t have one',
)]
class GenerateArticleSlugsCommand extends Command
{
    public function __construct(
        private ArticleRepository $articleRepository,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $articles = $this->articleRepository->findAll();
        $updated = 0;

        foreach ($articles as $article) {
            if (!$article->getSlug() || empty($article->getSlug())) {
                $slug = $this->slugify($article->getTitle());
                $article->setSlug($slug);
                $updated++;
                $io->info("Slug généré pour: {$article->getTitle()} -> {$slug}");
            }
        }

        if ($updated > 0) {
            $this->entityManager->flush();
            $io->success("$updated slug(s) d'article(s) généré(s) avec succès !");
        } else {
            $io->info('Tous les articles ont déjà un slug.');
        }

        return Command::SUCCESS;
    }

    private function slugify(string $text): string
    {
        // Remplacer les caractères non-alphanumériques par des tirets
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        
        // Translittération
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        
        // Supprimer les caractères non désirés
        $text = preg_replace('~[^-\w]+~', '', $text);
        
        // Trim
        $text = trim($text, '-');
        
        // Supprimer les tirets en double
        $text = preg_replace('~-+~', '-', $text);
        
        // Minuscules
        $text = strtolower($text);
        
        if (empty($text)) {
            return 'n-a';
        }
        
        return $text;
    }
}