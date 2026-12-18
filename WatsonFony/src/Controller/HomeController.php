<?php

namespace App\Controller;

use App\Repository\LinkRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(LinkRepository $linkRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'links' => $linkRepository->findAll(),
        ]);
    }

    // #[Route('/link/{id}', name: 'app_link_show')]
    // public function showLink(int $id): Response
    // {
        // return new Response("A faire");
    // }

    // #[Route('/tag/{id}', name: 'app_tag_show')]
    // public function showTag(int $id): Response
    // {
        // return new Response("A faire");
    // }

    // #[Route('/login', name: 'app_login')]
    // public function login(): Response
    // {
        // return new Response("A faire");
    // }

    // #[Route('/logout', name: 'app_logout')]
    // public function logout(): void
    // {
        // Géré automatiquement par Symfony A faire !!!!!
    // }
}
