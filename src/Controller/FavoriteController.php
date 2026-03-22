<?php
namespace App\Controller;

use App\Repository\AnimesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Process\Process;

class FavoriteController extends AbstractController
{
    #[Route('/api/anime/{id}/favorite', name: 'app_anime_favorite', methods: ['POST'])]
    public function toggleFavorite(int $id, Request $request, AnimesRepository $animesRepository): JsonResponse
    {
        $anime = $animesRepository->find($id);
        if (!$anime) {
            return $this->json(['success' => false, 'message' => 'Anime not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $action = $data['action'] ?? 'add';

        if ($action === 'add') {
            $process = new Process([
                'python3',
                $this->getParameter('kernel.project_dir') . '/scrape_ep.py',
                '--anime_id',
                (string) $id
            ]);

            $process->start();

            return $this->json([
                'success' => true,
                'message' => 'Anime added to favorites and episode scraping started',
                'processId' => $process->getPid()
            ]);
        }

        return $this->json(['success' => true, 'message' => 'Anime removed from favorites']);
    }

    #[Route('/api/scrape/status/{processId}', name: 'app_scrape_status', methods: ['GET'])]
    public function getScrapeStatus(int $processId): JsonResponse
    {
        $process = new Process(['ps', '-p', (string) $processId]);
        $process->run();

        $isRunning = $process->isSuccessful();

        return $this->json([
            'running' => $isRunning,
            'message' => $isRunning ? 'Scraping in progress' : 'Scraping completed'
        ]);
    }
}