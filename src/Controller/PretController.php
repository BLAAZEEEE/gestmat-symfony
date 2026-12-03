<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Entity\Pret;
use App\Entity\User;
use App\Form\PretType;
use App\Repository\PretRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/prets', name: 'app_pret_')]
class PretController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(PretRepository $repo): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('pret/index.html.twig', [
            'prets' => $repo->findDeLEmprunteur($user),
        ]);
    }

    // Bonus « Les retards » : les prêts non rendus dont la date prévue est dépassée
    #[Route('/retards', name: 'retards', methods: ['GET'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retards(PretRepository $repo): Response
    {
        return $this->render('pret/retards.html.twig', [
            'prets' => $repo->findEnRetard(),
        ]);
    }

    #[Route('/nouveau/{id}', name: 'new', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function new(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        if (!$materiel->estDisponible()) {
            $this->addFlash('danger', 'Ce matériel est déjà emprunté : il ne peut pas être prêté.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        $pret = new Pret();
        $pret->setMateriel($materiel);
        // La date de début est toujours la date du jour, fixée ici et non par le formulaire
        $pret->setDateDebut(new \DateTimeImmutable('today'));

        $form = $this->createForm(PretType::class, $pret);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($pret);
            $em->flush();
            $this->addFlash('success', 'Le prêt a été enregistré.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('pret/new.html.twig', [
            'form' => $form,
            'materiel' => $materiel,
        ]);
    }

    #[Route('/{id}/retour', name: 'retour', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retour(Request $request, Pret $pret, EntityManagerInterface $em): Response
    {
        $materielId = $pret->getMateriel()->getId();

        if (!$this->isCsrfTokenValid('retour'.$pret->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton invalide : le retour n\'a pas été enregistré.');
        } elseif (!$pret->estEnCours()) {
            $this->addFlash('danger', 'Ce prêt est déjà rendu.');
        } else {
            $pret->setDateRetour(new \DateTimeImmutable('today'));
            $em->flush();
            $this->addFlash('success', 'Le retour a été enregistré.');
        }

        return $this->redirectToRoute('app_materiel_show', ['id' => $materielId]);
    }
}
