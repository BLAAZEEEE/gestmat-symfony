<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Form\MaterielType;
use App\Repository\MaterielRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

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

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($materiel);
            $em->flush();
            $this->addFlash('success', 'Le matériel a été ajouté.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function edit(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Pas de persist() : Doctrine suit déjà ce matériel chargé depuis la base
            $em->flush();
            $this->addFlash('success', 'Le matériel a été modifié.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/edit.html.twig', [
            'form' => $form,
            'materiel' => $materiel,
        ]);
    }

    // Identifiant inexistant : le MapEntity automatique renvoie une erreur 404
    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function delete(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$materiel->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton invalide : le matériel n\'a pas été supprimé.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        $em->remove($materiel);
        $em->flush();
        $this->addFlash('success', 'Le matériel a été supprimé.');

        return $this->redirectToRoute('app_materiel_index');
    }

    #[Route('/categorie/{id}', name: 'categorie', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function categorie(Categorie $categorie): Response
    {
        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }
}
