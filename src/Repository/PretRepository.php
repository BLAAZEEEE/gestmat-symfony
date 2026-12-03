<?php

namespace App\Repository;

use App\Entity\Pret;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Pret>
 */
class PretRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pret::class);
    }

    /**
     * Les prêts d'un utilisateur, du plus récent au plus ancien, avec leur matériel.
     *
     * @return Pret[]
     */
    public function findDeLEmprunteur(User $user): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('m')
            ->join('p.materiel', 'm')
            ->andWhere('p.emprunteur = :user')
            ->setParameter('user', $user)
            ->orderBy('p.dateDebut', 'DESC')
            ->addOrderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Les prêts en retard (non rendus, date de retour prévue dépassée), les plus anciens d'abord.
     *
     * @return Pret[]
     */
    public function findEnRetard(): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('m', 'u')
            ->join('p.materiel', 'm')
            ->join('p.emprunteur', 'u')
            ->andWhere('p.dateRetour IS NULL')
            ->andWhere('p.dateRetourPrevue < :aujourdhui')
            ->setParameter('aujourdhui', new \DateTimeImmutable('today'), Types::DATE_IMMUTABLE)
            ->orderBy('p.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
