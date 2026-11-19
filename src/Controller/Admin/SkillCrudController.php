<?php

declare(strict_types=1);

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace App\Controller\Admin;

use App\Entity\Skill;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Skill>
 */
class SkillCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Skill::class;
    }

    #[\Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Compétence')
            ->setEntityLabelInPlural('Compétences')
            ->setDefaultSort(['position' => 'ASC'])
        ;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();

        yield TextField::new('name', 'Nom')
            ->setHelp('Exemple : PHP, Symfony, Docker, Figma...');

        yield TextField::new('slug', 'Slug')
            ->setHelp('Exemple : php, symfony, docker, figma...');

        yield AssociationField::new('skillType', 'Catégorie');

        yield BooleanField::new('published', 'Publié');

        yield TextField::new('logo', 'Logo')
            ->setHelp('Exemple : skills-sysadmin.png (doit être présent dans public/images/skills/)');

        yield IntegerField::new('level', 'Niveau')
            ->setHelp('Échelle de 1 à 10 pour indiquer le niveau de maîtrise.')
            ->hideOnIndex();

        yield IntegerField::new('position', 'Ordre')
            ->setHelp('Permet de classer les compétences au sein d\'une même catégorie.')
            ->hideOnIndex();

        yield IntegerField::new('startYear', 'Année de début')
            ->setHelp('Année à laquelle vous avez commencé à utiliser cette compétence.')
            ->hideOnIndex();

        yield IntegerField::new('endYear', 'Année de fin')
            ->setHelp('Laissez vide si vous l\'utilisez toujours actuellement.')
            ->hideOnIndex();
    }
}
