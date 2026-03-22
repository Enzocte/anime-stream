<?php

namespace App\Controller;

use App\Entity\Commentaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommentaireController extends AbstractController
{
    #[Route('/commentaire/add', name: 'app_commentaire_add', methods: ['POST'])]
    public function addComment(Request $request, EntityManagerInterface $entityManager): Response
    {
        $episodeId = $request->request->get('episode_id');
        $content = $request->request->get('contenue');
        $userName = $request->request->get('userName');

        if (!$episodeId || !$content) {
            $this->addFlash('error', 'Missing required comment information');
            return $this->redirectToReferer($request);
        }

        $commentaire = new Commentaire();
        $commentaire->setEpisodeId($episodeId);
        $commentaire->setUserName($userName ?: 'Guest');
        $commentaire->setContenue($content);

        $entityManager->persist($commentaire);
        $entityManager->flush();

        return $this->redirectToRoute('app_watch', [
            'animeId' => $request->query->get('animeId'),
            'episodeId' => $episodeId
        ]);
    }

    private function redirectToReferer(Request $request): Response
    {
        $referer = $request->headers->get('referer');
        return $referer ? $this->redirect($referer) : $this->redirectToRoute('app_homepage');
    }
}