<?php
namespace App\Controller;

use App\Entity\Anime;
use App\Repository\AnimeRepository;
use App\Repository\CommentaireRepository;
use App\Repository\EpisodeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WatchController extends AbstractController
{
    #[Route('/watch/{animeId}/{episodeId}', name: 'app_watch')]
    public function watch(
        int                   $animeId,
        int                   $episodeId,
        AnimeRepository       $animeRepository,
        EpisodeRepository     $episodeRepository,
        CommentaireRepository $commentaireRepository
    ): Response
    {
        $anime = $animeRepository->find($animeId);

        if (!$anime) {
            throw $this->createNotFoundException('Anime not found');
        }

        $episode = $episodeRepository->find($episodeId);

        if (!$episode) {
            throw $this->createNotFoundException('Episode not found');
        }

        $episodes = $episodeRepository->findBy(['animeId' => $animeId], ['numero' => 'ASC']);

        $prevEpisode = null;
        $nextEpisode = null;

        foreach ($episodes as $key => $ep) {
            if ($ep->getId() === $episode->getId()) {
                if ($key > 0) {
                    $prevEpisode = $episodes[$key - 1];
                }
                if ($key < count($episodes) - 1) {
                    $nextEpisode = $episodes[$key + 1];
                }
                break;
            }
        }

        $commentaires = $commentaireRepository->findBy(['episodeId' => $episodeId]);

        $categories = $anime->getCategories()->toArray();
        $categoryIds = array_map(fn($category) => $category->getId(), $categories);

        $allAnimes = $animeRepository->findAll();
        $filteredAnimes = [];

        foreach ($allAnimes as $matchAnime) {
            if ($matchAnime->getId() === $anime->getId()) {
                continue;
            }

            $animeCategories = $matchAnime->getCategories()->toArray();
            $animeCategoryIds = array_map(fn($category) => $category->getId(), $animeCategories);

            $commonCategories = array_intersect($categoryIds, $animeCategoryIds);
            $matchScore = count($commonCategories) / max(count($categoryIds), 1) * 100;

            $matchAnime->matchScore = round($matchScore);
            $filteredAnimes[] = $matchAnime;
        }

        usort($filteredAnimes, function($a, $b) {
            return $b->matchScore - $a->matchScore;
        });

        $relatedAnimes = array_slice($filteredAnimes, 0, 5);

        return $this->render('anime/watch.html.twig', [
            'anime' => $anime,
            'episode' => $episode,
            'episodes' => $episodes,
            'prevEpisode' => $prevEpisode,
            'nextEpisode' => $nextEpisode,
            'commentaires' => $commentaires,
            'relatedAnimes' => $relatedAnimes,
        ]);
    }

    #[Route('/episode/{id}/watched', name: 'app_episode_watched', methods: ['POST'])]
    public function markEpisodeAsWatched(
        int $id,
        EpisodeRepository $episodeRepository,
        EntityManagerInterface $entityManager
    ): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['success' => false, 'message' => 'User not authenticated'], 401);
        }

        $episode = $episodeRepository->find($id);
        if (!$episode) {
            return $this->json(['success' => false, 'message' => 'Episode not found'], 404);
        }

        $watchedEpisode = $entityManager->getRepository(\App\Entity\WatchedEpisode::class)
            ->findOneBy(['user' => $user->getId(), 'episode' => $id]);

        if (!$watchedEpisode) {
            $watchedEpisode = new \App\Entity\WatchedEpisode();
            $watchedEpisode->setUserId($user->getId());
            $watchedEpisode->setEpisodeId($episode->getId());
            $watchedEpisode->setWatchedAt(new \DateTime());

            $entityManager->persist($watchedEpisode);
            $entityManager->flush();
        }

        return $this->json(['success' => true]);
    }

    #[Route('/anime/{id}/episodes', name: 'app_anime_episodes')]
    public function animeEpisodes(
        int $id,
        AnimeRepository $animeRepository,
        EpisodeRepository $episodeRepository
    ): Response
    {
        $anime = $animeRepository->find($id);

        if (!$anime) {
            throw $this->createNotFoundException('Anime not found');
        }

        $episodes = $episodeRepository->findBy(['animeId' => $id], ['numero' => 'ASC']);


        return $this->render('anime/episodes.html.twig', [
            'anime' => $anime,
            'episodes' => $episodes
        ]);
    }
}