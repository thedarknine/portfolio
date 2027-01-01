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

use App\Controller\Admin\Trait\SortableCrudTrait;
use App\Entity\PageInfo;
use App\Enum\PageCategory;
use App\Repository\PageInfoRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<PageInfo>
 */
class PageInfoCrudController extends AbstractCrudController
{
    /**
     * @use SortableCrudTrait<PageInfo>
     */
    use SortableCrudTrait;

    public static function getEntityFqcn(): string
    {
        return PageInfo::class;
    }

    #[\Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Contenu de Page')
            ->setEntityLabelInPlural('Contenus de Pages')
            ->setDefaultSort(['position' => 'ASC'])
            ->showEntityActionsInlined()
        ;
    }

    #[\Override]
    public function configureActions(Actions $actions): Actions
    {
        $actions = $this->addSortableActions($actions);

        $cancelAction = Action::new('cancel', 'Annuler', 'fa fa-times')
            ->linkToCrudAction(Action::INDEX)
            ->setCssClass('btn btn-warning');

        return $actions
            ->add(Crud::PAGE_EDIT, $cancelAction)
            ->add(Crud::PAGE_NEW, $cancelAction);
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();

        yield TextField::new('title', 'Page')
            ->setHelp('Exemple : Accueil, À propos, Créations...');

        yield AssociationField::new('parent', 'Parent')
            ->setFormTypeOption('choice_label', 'title')
            ->setFormTypeOption('query_builder', fn (PageInfoRepository $repository): QueryBuilder => $repository->createQueryBuilder('p')
                ->andWhere('p.parent IS NULL')
                ->orderBy('p.position', \SortDirection::Ascending))
            ->setHelp('Sélectionnez la page parente si cette page est une sous-page.');

        yield ChoiceField::new('category', 'Catégorie')
            ->setChoices([
                'Parcours'          => PageCategory::CAREER,
                'Centre d\'intérêt' => PageCategory::INTEREST,
                'À propos'          => PageCategory::ABOUT,
            ])
            ->formatValue(fn ($value, $entity) => $value instanceof PageCategory ? $value->getLabel() : $value);

        yield IntegerField::new('position', 'Ordre d\'affichage')
            ->setRequired(false)
            ->setHelp('Plus le chiffre est bas, plus il apparaît en premier.')
            ->hideOnIndex();

        yield BooleanField::new('published', 'Publié')
            ->setFormTypeOption('attr', ['checked' => true]);

        // Configure slug linked to 'title' for automatic generation
        yield SlugField::new('slug', 'Slug (URL)')
            // Based on 'title' for automatic generation in JS
            ->setTargetFieldName('title')
            ->setHelp('Identifiant unique pour l\'URL (généré automatiquement à partir du titre).')
            // Optional: make it editable or not
            ->setFormTypeOption('disabled', false);

        yield TextField::new('technicalName', 'Nom technique')
            ->setHelp('Identifiant interne (ex: "home", "about", "creations").')
            ->hideOnIndex();

        yield TextField::new('tagline', 'Tagline')
            ->setHelp('La phrase d\'introduction principale de la page.');

        yield BooleanField::new('inHeader', 'Header')
            ->setHelp('Si activé, cette page apparaîtra dans le menu de navigation principal du site.')
            ->renderAsSwitch(true);

        // TextareaField est plus adapté ici qu'un éditeur HTML lourd pour des sous-titres ou blocs courts
        yield TextareaField::new('subtitle', 'Sous-titre')
            ->setHelp('Texte complémentaire sous le titre principal.')
            ->hideOnIndex();

        yield TextareaField::new('quote', 'Citation')
            ->setHelp('Une phrase inspirante, une note d\'intention (ex: pour la section Photos).')
            ->hideOnIndex();
    }
}
