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

use App\Controller\Admin\ArcadeTypeCrudController;
use App\Entity\ArcadeType;

/**
 * @extends AdminCrudTestCase<ArcadeTypeCrudController>
 */
final class ArcadeTypeCrudControllerTest extends AdminCrudTestCase
{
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
            'ArcadeType[name]'     => 'Test category',
            'ArcadeType[slug]'     => 'test-category',
            'ArcadeType[position]' => 0,
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $category = $this->entityManager->getRepository(ArcadeType::class)->findOneBy(['slug' => 'test-category']);
        $this->assertInstanceOf(ArcadeType::class, $category);
    }

    #[\Override]
    protected function getControllerFqcn(): string
    {
        return ArcadeTypeCrudController::class;
    }
}
