<?php

declare(strict_types=1);

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace App\Tests\Integration\Controller\Admin;

use App\Controller\Admin\DashboardController;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Controller\CrudControllerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Test\AbstractCrudTestCase;

/**
 * Base class of the CRUD controller tests: every test runs on the main dashboard,
 * logged in as an administrator.
 *
 * EasyAdmin's AbstractCrudTestCase logs nobody in and loads no fixtures. The admin
 * created here is rolled back after each test by DAMA\DoctrineTestBundle.
 *
 * @template TCrudController of CrudControllerInterface
 *
 * @extends AbstractCrudTestCase<TCrudController>
 */
abstract class AdminCrudTestCase extends AbstractCrudTestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        $admin = new User()
            ->setEmail('admin@portfolio.test')
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword('any_hash')
            ->setGoogleAuthenticatorSecret('TESTSECRETTESTSECRET');
        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $this->client->loginUser($admin);
    }

    #[\Override]
    protected function getDashboardFqcn(): string
    {
        return DashboardController::class;
    }
}
