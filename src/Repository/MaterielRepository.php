<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    /**
     * Tous les matériels triés par nom, avec leur catégorie, en une seule requête.
     * Si $recherche est rempli, seuls les matériels dont le nom la contient sont gardés.
     *
     * @return Materiel[]
     */
    public function findAvecCategorie(?string $recherche = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->addSelect('c')
            ->join('m.categorie', 'c')
            ->orderBy('m.nom', 'ASC');

        if ($recherche !== null && $recherche !== '') {
            // Paramètre lié : la saisie n'est jamais collée dans le SQL
            $qb->andWhere('m.nom LIKE :recherche')
                ->setParameter('recherche', '%'.$recherche.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
