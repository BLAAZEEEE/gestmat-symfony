<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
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

        foreach ($donnees as $i => [$nom, $nomCategorie, $date, $description]) {
            $materiel = new Materiel();
            $materiel->setNom($nom);
            $materiel->setReference(sprintf('MAT-%04d', $i + 1));
            $materiel->setCategorie($categories[$nomCategorie]);
            $materiel->setDateAchat($date ? new \DateTimeImmutable($date) : null);
            $materiel->setDescription($description);
            $manager->persist($materiel);
        }

        $manager->flush();
    }
}
