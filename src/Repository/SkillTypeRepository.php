<?php

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace App\Repository;

use App\Entity\SkillType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SkillType>
 */
class SkillTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SkillType::class);
    }

    /**
     * @return SkillType[] Returns an array of SkillType objects
     */
    public function getSkillTypes(): array
    {
        return $this->createQueryBuilder('sklt')
            ->select('sklt')
            ->andWhere('sklt.published = 1')
            ->orderBy('sklt.position', \SortDirection::Ascending)
            ->getQuery()
            ->getResult();
    }
}
