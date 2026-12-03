<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Entity\Pret;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Comptes de test, tous avec le mot de passe « motdepasse »
        $comptes = [
            ['admin@gestmat.fr', ['ROLE_ADMIN']],
            ['gestion@gestmat.fr', ['ROLE_GESTIONNAIRE']],
            ['eleve@gestmat.fr', []],
            ['eleve2@gestmat.fr', []],
        ];
        $users = [];
        foreach ($comptes as [$email, $roles]) {
            $user = new User();
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, 'motdepasse'));
            $manager->persist($user);
            $users[$email] = $user;
        }
        $categories = [];
        foreach (['Ordinateur portable', 'Vidéoprojecteur', 'Caméra', 'Kit Arduino'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categories[$nom] = $categorie;
        }

        // [nom, catégorie, date d'achat ou null, description ou null]
        $donnees = [
            ['Ordinateur Dell Latitude 5440', 'Ordinateur portable', '2023-09-01', 'Écran 14 pouces, 16 Go de RAM.'],
            ['Ordinateur HP ProBook 450', 'Ordinateur portable', '2022-01-15', null],
            ['Ordinateur Lenovo ThinkPad E14', 'Ordinateur portable', null, null],
            ['Vidéoprojecteur Epson EB-W51', 'Vidéoprojecteur', '2021-06-10', 'Livré avec sa télécommande et un câble HDMI.'],
            ['Vidéoprojecteur BenQ MW560', 'Vidéoprojecteur', null, null],
            ['Caméra Canon Legria HF G70', 'Caméra', '2024-03-20', 'Carte SD 64 Go et trépied fournis.'],
            ['Caméra GoPro Hero 12', 'Caméra', '2024-11-05', null],
            ['Kit Arduino Uno Starter', 'Kit Arduino', '2020-10-02', 'Carte Uno, plaque d\'essai, LED et capteurs.'],
            ['Kit Arduino Mega', 'Kit Arduino', null, null],
            ['Kit Arduino capteurs IoT', 'Kit Arduino', '2023-02-14', null],
        ];

        $materiels = [];
        foreach ($donnees as $i => [$nom, $nomCategorie, $date, $description]) {
            $materiel = new Materiel();
            $materiel->setNom($nom);
            $materiel->setReference(sprintf('MAT-%04d', $i + 1));
            $materiel->setCategorie($categories[$nomCategorie]);
            $materiel->setDateAchat($date ? new \DateTimeImmutable($date) : null);
            $materiel->setDescription($description);
            $manager->persist($materiel);
            $materiels[$materiel->getReference()] = $materiel;
        }

        // Trois prêts, dates relatives au jour du chargement :
        // [référence, emprunteur, début, retour prévu, retour réel ou null]
        $prets = [
            ['MAT-0001', 'eleve@gestmat.fr', '-20 days', '-10 days', '-12 days'], // rendu
            ['MAT-0004', 'eleve@gestmat.fr', '-2 days', '+5 days', null],         // en cours
            ['MAT-0006', 'eleve2@gestmat.fr', '-15 days', '-3 days', null],       // en retard
        ];
        foreach ($prets as [$reference, $email, $debut, $prevue, $retour]) {
            $pret = new Pret();
            $pret->setMateriel($materiels[$reference]);
            $pret->setEmprunteur($users[$email]);
            $pret->setDateDebut(new \DateTimeImmutable('today '.$debut));
            $pret->setDateRetourPrevue(new \DateTimeImmutable('today '.$prevue));
            $pret->setDateRetour($retour ? new \DateTimeImmutable('today '.$retour) : null);
            $manager->persist($pret);
        }

        $manager->flush();
    }
}
