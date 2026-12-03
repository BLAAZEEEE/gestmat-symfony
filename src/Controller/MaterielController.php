<?php

namespace App\Controller;

use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels', name: 'app_materiel_')]
class MaterielController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(MaterielRepository $repo): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => $repo->findAvecCategorie(),
        ]);
    }
}
