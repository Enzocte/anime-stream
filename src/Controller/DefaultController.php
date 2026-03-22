<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Animes;
use App\Entity\Categories;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class DefaultController extends AbstractController
{
    #[\Symfony\Component\Routing\Annotation\Route('/', name: 'app_homepage')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $allAnimes = $entityManager->createQueryBuilder()
            ->select('a', 'c')
            ->from('App\Entity\Animes', 'a')
            ->leftJoin('a.categories', 'c')
            ->getQuery()
            ->getResult();

        shuffle($allAnimes);

        $randomAnimes = array_slice($allAnimes, 0, 3);

        shuffle($allAnimes);

        $randomHero = $allAnimes[0];

        $popularCategories = $entityManager->createQueryBuilder()
            ->select('c')
            ->from('App\Entity\Categories', 'c')
            ->orderBy('c.id', 'ASC')
            ->getQuery()
            ->getResult();

        shuffle($popularCategories);

        $popularCategories = array_slice($popularCategories, 0, 8);

        $randomAnimesCat = [];
        foreach ($popularCategories as $category) {
            $animesInCategory = array_filter($allAnimes, function($anime) use ($category) {
                foreach ($anime->getCategories() as $animeCategory) {
                    if ($animeCategory->getId() === $category->getId()) {
                        return true;
                    }
                }
                return false;
            });

            if (!empty($animesInCategory)) {
                $randomAnimesCat[] = $animesInCategory[array_rand($animesInCategory)];
            } else {
                $randomAnimesCat[] = $allAnimes[array_rand($allAnimes)];
            }
        }

        return $this->render('default/index.html.twig', [
            'randomHero' => $randomHero,
            'randomAnimes' => $randomAnimes,
            'popularCategories' => $popularCategories,
            'randomAnimesCat' => $randomAnimesCat,
        ]);
    }

    #[Route('/Animes', name: 'app_animes')]
    public function animes(Request $request, EntityManagerInterface $entityManager): Response
    {
        $categoryIds = $request->query->all('categories');
        $searchTerm = $request->query->get('search');
        $page = max(1, (int)$request->query->get('page', 1));
        $sort = $request->query->get('sort', 'asc');
        $itemsPerPage = 12;

        $animeRepository = $entityManager->getRepository(Animes::class);
        $categoryRepository = $entityManager->getRepository(Categories::class);

        $categories = $categoryRepository->findAll();

        $queryBuilder = $entityManager->createQueryBuilder()
            ->select('a')
            ->from(Animes::class, 'a');

        if (!empty($categoryIds)) {
            $queryBuilder
                ->innerJoin('a.categories', 'c')
                ->andWhere('c.id IN (:categoryIds)')
                ->setParameter('categoryIds', $categoryIds);
        }

        if ($searchTerm) {
            $queryBuilder
                ->andWhere('a.nom LIKE :searchTerm OR a.description LIKE :searchTerm')
                ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }

        $countQuery = clone $queryBuilder;
        $countQuery->select('COUNT(DISTINCT a.id)');
        $totalItems = $countQuery->getQuery()->getSingleScalarResult();

        $totalPages = ceil($totalItems / $itemsPerPage);
        $currentPage = min($page, $totalPages ?: 1);

        $queryBuilder
            ->orderBy('a.nom', $sort === 'desc' ? 'DESC' : 'ASC')
            ->setFirstResult(($currentPage - 1) * $itemsPerPage)
            ->setMaxResults($itemsPerPage);

        if (!empty($categoryIds)) {
            $queryBuilder->distinct();
        }

        $paginatedAnimes = $queryBuilder->getQuery()->getResult();

        $animes = $animeRepository->findAll();

        $animeHero = $animes ? $animes[array_rand($animes)] : null;

        return $this->render('default/animes.html.twig', [
            'animeHero' => $animeHero,
            'animes' => $animes,
            'paginatedAnimes' => $paginatedAnimes,
            'categories' => $categories,
            'selectedCategories' => $categoryIds,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/Animes/{id}', requirements:["id"=> "\d+"], name: 'app_anime')]
    public function anime(int $id, EntityManagerInterface $entityManager): Response
    {
        $anime = $entityManager->getRepository(Animes::class)->find($id);

        if (!$anime) {
            throw $this->createNotFoundException('Anime not found');
        }

        $categories = $anime->getCategories()->toArray();
        $categoryIds = array_map(fn($category) => $category->getId(), $categories);

        $exactMatchQuery = $entityManager->createQueryBuilder()
            ->select('a', 'c')
            ->from(Animes::class, 'a')
            ->leftJoin('a.categories', 'c')
            ->where('a.id != :currentId')
            ->setParameter('currentId', $id)
            ->getQuery()
            ->getResult();

        $exactMatches = [];
        $partialMatches = [];

        foreach ($exactMatchQuery as $matchAnime) {
            if ($matchAnime->getId() === $anime->getId()) {
                continue;
            }

            $animeCategories = $matchAnime->getCategories()->toArray();
            $animeCategoryIds = array_map(fn($category) => $category->getId(), $animeCategories);

            $commonCategories = array_intersect($categoryIds, $animeCategoryIds);
            $matchScore = count($commonCategories) / max(count($categoryIds), 1) * 100;

            $matchAnime->matchScore = round($matchScore);

            if (count($commonCategories) >= count($categoryIds) - 1) {
                $exactMatches[] = $matchAnime;
            }
            elseif (count($commonCategories) > 0) {
                $partialMatches[] = $matchAnime;
            }
        }

        shuffle($exactMatches);

        $relatedAnimes = array_slice($exactMatches, 0, 4);

        if (count($relatedAnimes) < 4 && !empty($partialMatches)) {
            shuffle($partialMatches);
            $relatedAnimes = array_merge(
                $relatedAnimes,
                array_slice($partialMatches, 0, 4 - count($relatedAnimes))
            );
        }

        $episodes = $entityManager->getRepository('App\Entity\Episode')
            ->findBy(['animeId' => $id], ['numero' => 'ASC']);

        return $this->render('default/anime.html.twig', [
            'anime' => $anime,
            'relatedAnimes' => $relatedAnimes,
            'episodes' => $episodes ?? []
        ]);
    }

    #[Route('/MyList', name: 'app_myList')]
    public function myList(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $favoriteAnimes = $user ? $user->getFavoriteAnimes() : [];

        return $this->render('default/myList.html.twig', [
            'favoriteAnimes' => $favoriteAnimes,
        ]);
    }
}