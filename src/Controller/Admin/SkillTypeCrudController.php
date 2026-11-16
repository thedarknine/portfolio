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

use App\Entity\SkillType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<SkillType>
 */
class SkillTypeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return SkillType::class;
    }

    #[\Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Type de compétence')
            ->setEntityLabelInPlural('Types de compétences')
            ->setDefaultSort(['position' => 'ASC'])
            ->showEntityActionsInlined()
        ;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();

        yield TextField::new('name', 'Nom du type')
            ->setHelp('Exemple : Back-end, Front-end, Gestion de projet...');

        yield TextField::new('slug', 'Slug');

        yield BooleanField::new('published', 'Publié');

        yield TextField::new('logo', 'Logo')
            ->setHelp('Nom du fichier dans public/images/skills/ (ex. sysadmin.webp)')
            ->hideOnIndex();

        yield TextEditorField::new('description', 'Description')
            ->setNumOfRows(5)
            ->hideOnIndex();

        yield IntegerField::new('position', 'Ordre')
            ->setHelp('Définit l\'ordre d\'apparition sur le site.')
            ->hideOnIndex();
    }
}
