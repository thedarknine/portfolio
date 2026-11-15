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

use App\Controller\Admin\CreationTypeCrudController;
use App\Controller\Admin\DashboardController;
use App\Entity\CreationType;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Test\AbstractCrudTestCase;

/**
 * @extends AbstractCrudTestCase<CreationTypeCrudController>
 */
final class CreationTypeCrudControllerTest extends AbstractCrudTestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        // The base class logs nobody in and loads no fixtures
        $admin = new User()
            ->setEmail('admin@portfolio.test')
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword('any_hash')
            ->setGoogleAuthenticatorSecret('TESTSECRETTESTSECRET');
        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $this->client->loginUser($admin);
    }

    public function testIndexListsTheCategories(): void
    {
        $this->client->request('GET', $this->generateIndexUrl());

        self::assertResponseIsSuccessful();
        $this->assertIndexColumnExists('name');
        $this->assertIndexColumnExists('slug');
        $this->assertIndexColumnNotExists('position');
    }

    public function testNewFormHasTheExpectedFields(): void
    {
        $this->client->request('GET', $this->generateNewFormUrl());

        self::assertResponseIsSuccessful();
        $this->assertFormFieldExists('name');
        $this->assertFormFieldExists('slug');
        $this->assertFormFieldExists('position');
        $this->assertFormFieldNotExists('id');
    }

    public function testCategoryCanBeCreated(): void
    {
        $crawler = $this->client->request('GET', $this->generateNewFormUrl());

        $form = $crawler->filter($this->getEntityFormSelector())->form([
            'CreationType[name]'     => 'Test category',
            'CreationType[slug]'     => 'test-category',
            'CreationType[position]' => 0,
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $category = $this->entityManager->getRepository(CreationType::class)->findOneBy(['slug' => 'test-category']);
        $this->assertInstanceOf(CreationType::class, $category);
    }

    #[\Override]
    protected function getControllerFqcn(): string
    {
        return CreationTypeCrudController::class;
    }

    #[\Override]
    protected function getDashboardFqcn(): string
    {
        return DashboardController::class;
    }
}
