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

use App\Controller\Admin\SkillCrudController;
use App\Entity\Skill;
use App\Entity\SkillType;

/**
 * @extends AdminCrudTestCase<SkillCrudController>
 */
final class SkillCrudControllerTest extends AdminCrudTestCase
{
    public function testIndexListsTheSkills(): void
    {
        $this->client->request('GET', $this->generateIndexUrl());

        self::assertResponseIsSuccessful();
        $this->assertIndexColumnExists('name');
        $this->assertIndexColumnExists('slug');
        $this->assertIndexColumnExists('skillType');
        $this->assertIndexColumnNotExists('position');
        $this->assertIndexColumnNotExists('level');
    }

    public function testNewFormHasTheExpectedFields(): void
    {
        $this->client->request('GET', $this->generateNewFormUrl());

        self::assertResponseIsSuccessful();
        foreach (['name', 'slug', 'skillType', 'published', 'logo', 'level', 'position', 'startYear', 'endYear'] as $field) {
            $this->assertFormFieldExists($field);
        }
        $this->assertFormFieldNotExists('id');
    }

    public function testSkillCanBeCreatedInAType(): void
    {
        $skillType = $this->createSkillType();

        $this->submitNewForm($this->validFormValues() + [
            // An association field takes the id of the related entity
            'Skill[skillType]' => (string) $skillType->getId(),
        ]);

        self::assertResponseRedirects();
        $skill = $this->findSkill();
        $this->assertInstanceOf(Skill::class, $skill);
        $this->assertSame($skillType->getId(), $skill->getSkillType()?->getId());
        $this->assertTrue($skill->isPublished());
    }

    public function testSkillWithoutTypeIsRejected(): void
    {
        // Without an explicit empty value, the browser would send the first type of the list
        $this->submitNewForm($this->validFormValues() + ['Skill[skillType]' => '']);

        // EasyAdmin renders the form again with its errors, with a 422 status (CrudResponseListener)
        self::assertResponseStatusCodeSame(422);
        $this->assertNull($this->findSkill());
    }

    #[\Override]
    protected function getControllerFqcn(): string
    {
        return SkillCrudController::class;
    }

    /**
     * Values of every required field, except the skill type.
     *
     * @return array<string, bool|int|string>
     */
    private function validFormValues(): array
    {
        return [
            'Skill[name]'      => 'Test skill',
            'Skill[slug]'      => 'test-skill',
            'Skill[published]' => true,
            'Skill[logo]'      => 'test-skill.webp',
            'Skill[level]'     => 8,
            'Skill[position]'  => 0,
            'Skill[startYear]' => 2020,
        ];
    }

    /**
     * @param array<string, bool|int|string> $values
     */
    private function submitNewForm(array $values): void
    {
        $crawler = $this->client->request('GET', $this->generateNewFormUrl());
        $form    = $crawler->filter($this->getEntityFormSelector())->form();

        // Lets the test send values the select does not offer, like an empty skill type
        $form->disableValidation()->setValues($values);
        $this->client->submit($form);
    }

    /**
     * Creates the skill type the test links the skill to, so the test does not depend on the fixtures.
     */
    private function createSkillType(): SkillType
    {
        $skillType = new SkillType()
            ->setName('Test type')
            ->setSlug('test-type')
            ->setLogo('test-type.webp')
            ->setPosition(0)
            ->setPublished(true);

        $this->entityManager->persist($skillType);
        $this->entityManager->flush();

        return $skillType;
    }

    private function findSkill(): ?Skill
    {
        return $this->entityManager->getRepository(Skill::class)->findOneBy(['slug' => 'test-skill']);
    }
}
