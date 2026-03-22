<?php

namespace App\Controller;

use App\Repository\AnimeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Process\Process;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api', name: 'api_')]
class ApiController extends AbstractController
{
    private $projectDir;
    private $requestStack;

    public function __construct(string $projectDir, RequestStack $requestStack)
    {
        $this->projectDir = $projectDir;
        $this->requestStack = $requestStack;
    }

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    #[Route('/animes', name: 'animes_list', methods: ['GET'])]
    public function getAnimes(AnimeRepository $animeRepository): JsonResponse
    {
        $animes = $animeRepository->findAll();
        return $this->json($animes, 200, [], ['groups' => 'anime:list']);
    }

    #[Route('/animes/{id}', name: 'animes_show', methods: ['GET'])]
    public function getAnimeById(int $id, AnimeRepository $animeRepository): JsonResponse
    {
        $anime = $animeRepository->find($id);

        if (!$anime) {
            return $this->json(['error' => 'Anime not found'], 404);
        }

        return $this->json($anime, 200, [], ['groups' => 'anime:detail']);
    }

    #[Route('/animes/{id}/related', name: 'animes_related', methods: ['GET'])]
    public function getRelatedAnimes(int $id, AnimeRepository $animeRepository): JsonResponse
    {
        $anime = $animeRepository->find($id);

        if (!$anime) {
            return $this->json(['error' => 'Anime not found'], 404);
        }

        $relatedAnimes = $animeRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->json($relatedAnimes, 200, [], ['groups' => 'anime:list']);
    }

    #[Route('/anime/{id}/favorite', name: 'anime_favorite', methods: ['POST'])]
    public function toggleFavorite(Request $request, int $id, AnimeRepository $animeRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $action = $data['action'] ?? null;

        $anime = $animeRepository->find($id);
        if (!$anime) {
            return $this->json(['success' => false, 'message' => 'Anime not found'], 404);
        }

        if ($action === 'add') {
            $processId = uniqid();

            $scriptPath = $this->projectDir . '/scrape_ep.py';
            $logFile = $this->projectDir . '/var/log/scraping_' . $processId . '.log';

            $command = "python3 {$scriptPath} --anime_id {$id} > {$logFile} 2>&1 &";
            exec($command);

            $session = $this->getSession();
            $processes = $session->get('scraping_processes', []);
            $processes[$processId] = [
                'anime_id' => $id,
                'started_at' => time(),
                'status' => 'running',
                'log_file' => $logFile
            ];
            $session->set('scraping_processes', $processes);

            return $this->json([
                'success' => true,
                'message' => 'Started scraping episodes',
                'processId' => $processId
            ]);
        } elseif ($action === 'remove') {
            return $this->json(['success' => true, 'message' => 'Removed from favorites']);
        }

        return $this->json(['success' => false, 'message' => 'Invalid action'], 400);
    }

    #[Route('/scrape/status/{processId}', name: 'scrape_status', methods: ['GET'])]
    public function checkScrapeStatus(string $processId): JsonResponse
    {
        $session = $this->getSession();
        $processes = $session->get('scraping_processes', []);

        if (!isset($processes[$processId])) {
            return $this->json(['success' => false, 'message' => 'Process not found'], 404);
        }

        $processInfo = $processes[$processId];
        $startTime = $processInfo['started_at'];
        $currentTime = time();
        $elapsedTime = $currentTime - $startTime;

        $logFile = $processInfo['log_file'];
        $isRunning = true;
        $isSuccessful = false;
        $message = 'Scraping in progress';

        if (file_exists($logFile)) {
            $logContent = file_get_contents($logFile);

            if (strpos($logContent, 'Scraping terminé') !== false) {
                $isRunning = false;
                $isSuccessful = true;
                $message = 'Scraping completed successfully';
            }
            elseif ($elapsedTime > 300) {
                $isRunning = false;
                $message = 'Scraping timed out';
            }
            elseif (strpos($logContent, 'Error') !== false || strpos($logContent, 'Exception') !== false) {
                $isRunning = false;
                $message = 'Scraping failed: ' . substr($logContent, -200);
            }
        }

        if (!$isRunning) {
            $processes[$processId]['status'] = $isSuccessful ? 'completed' : 'failed';
            $session->set('scraping_processes', $processes);
        }

        return $this->json([
            'running' => $isRunning,
            'success' => $isSuccessful,
            'message' => $message,
            'elapsed' => $elapsedTime
        ]);
    }
}