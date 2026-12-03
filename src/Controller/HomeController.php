<?php

namespace App\Controller;

use App\Repository\MaterielRepository;
use App\Repository\PretRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(MaterielRepository $materielRepository, PretRepository $pretRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'nbMateriels' => $materielRepository->count(),
            // Bonus : un prêt en cours n'a pas encore de date de retour
            'nbPretsEnCours' => $pretRepository->count(['dateRetour' => null]),
        ]);
    }
}
