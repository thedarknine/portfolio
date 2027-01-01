<?php

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace App\Repository;

use App\Entity\PageInfo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PageInfo>
 */
class PageInfoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PageInfo::class);
    }

    /**
     * @return PageInfo[]
     */
    public function findByParentId(int $parentId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.parent = :parentId')
            ->setParameter('parentId', $parentId)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param array<string, mixed> $filters
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAllAsArray(?array $filters = []): array
    {
        $query = $this->createQueryBuilder('p')
            ->orderBy('p.position', \SortDirection::Ascending);

        foreach ($filters as $key => $value) {
            $query->andWhere("p.$key = :$key")
                ->setParameter($key, $value);
        }

        return $query->getQuery()
            ->getArrayResult(); // Associative array
    }

    /**
     * @return PageInfo[]
     */
    public function findRootPages(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.parent IS NULL')
            ->andWhere('p.published = :published')
            ->setParameter('published', true)
            ->orderBy('p.position', \SortDirection::Ascending)
            ->getQuery()
            ->getResult();
    }

    /**
     * Published root pages displayed in the header, with their children.
     *
     * @return PageInfo[]
     */
    public function findPublishedRootPagesInHeader(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.children', 'c')
            ->addSelect('c')
            ->andWhere('p.parent IS NULL')
            ->andWhere('p.published = :published')
            ->andWhere('p.inHeader = :inHeader')
            ->setParameter('published', true)
            ->setParameter('inHeader', true)
            ->orderBy('p.position', \SortDirection::Ascending)
            ->addOrderBy('c.position', \SortDirection::Ascending)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return PageInfo[]
     */
    public function findChildrenPages(bool $published = true, ?int $parentId = null): array
    {
        $query = $this->createQueryBuilder('p')
            ->orderBy('p.position', \SortDirection::Ascending);

        if (null !== $parentId) {
            $query->andWhere('p.parent = :parentId')
                ->setParameter('parentId', $parentId);
        } else {
            $query->andWhere('p.parent IS NOT NULL');
        }

        if ($published) {
            $query->andWhere('p.published = :published')
                ->setParameter('published', true);
        }

        return $query->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Page[] Returns an array of Page objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Page
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
