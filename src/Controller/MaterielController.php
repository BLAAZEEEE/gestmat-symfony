<?php

namespace App\Controller;

use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels', name: 'app_materiel_')]
class MaterielController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(MaterielRepository $repo, Request $request): Response
    {
        $q = trim($request->query->getString('q'));

        return $this->render('materiel/index.html.twig', [
            'materiels' => $repo->findAvecCategorie($q),
            'q' => $q,
        ]);
    }
}
