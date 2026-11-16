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

use App\Controller\Admin\SkillTypeCrudController;
use App\Entity\SkillType;

/**
 * @extends AdminCrudTestCase<SkillTypeCrudController>
 */
final class SkillTypeCrudControllerTest extends AdminCrudTestCase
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
        $this->assertFormFieldExists('published');
        $this->assertFormFieldExists('position');
        $this->assertFormFieldNotExists('id');
        $this->assertFormFieldExists('logo');
    }

    public function testCategoryCanBeCreated(): void
    {
        $crawler = $this->client->request('GET', $this->generateNewFormUrl());

        $form = $crawler->filter($this->getEntityFormSelector())->form([
            'SkillType[name]'      => 'Test category',
            'SkillType[slug]'      => 'test-category',
            'SkillType[published]' => true,
            'SkillType[position]'  => 0,
            'SkillType[logo]'      => 'test-logo.webp',
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $category = $this->entityManager->getRepository(SkillType::class)->findOneBy(['slug' => 'test-category']);
        $this->assertInstanceOf(SkillType::class, $category);
    }

    #[\Override]
    protected function getControllerFqcn(): string
    {
        return SkillTypeCrudController::class;
    }
}
