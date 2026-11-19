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

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\Font;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\GrayScale;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\ThemeColor;
use EasyCorp\Bundle\EasyAdminBundle\Config\Theme;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;

#[AdminDashboard(routePath: '/backstage', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    #[\Override]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    #[\Override]
    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Portfolio')
            ->setDefaultColorScheme('dark')
            ->setTheme(Theme::new()
                ->grays(GrayScale::SLATE)
                ->primaryColor(ThemeColor::Cyan)
                ->radius('sm')
                // ->font(base: 'Figtree', monospace: 'IBM Plex Mono')
                ->font(base: Font::System, monospace: Font::System),
            );
    }

    #[\Override]
    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::linkTo(SkillCrudController::class, 'Compétences', 'fa fa-code');

        yield MenuItem::linkTo(ArcadeTypeCrudController::class, 'Arcade > Catégories', 'fa-solid fa-gamepad');
        yield MenuItem::linkTo(CreationTypeCrudController::class, 'Types > Créations', 'fa fa-brush');
        yield MenuItem::linkTo(SkillTypeCrudController::class, 'Types > Compétences', 'fa fa-code');

        // yield MenuItem::linkTo(SomeCrudController::class, 'The Label', 'fas fa-list');
    }

    #[\Override]
    public function configureUserMenu(UserInterface $user): UserMenu
    {
        return parent::configureUserMenu($user)
            ->addMenuItems([
                MenuItem::linkToRoute('Double authentification', 'fa fa-user-shield', 'admin_profile'),
            ]);
    }

    #[\Override]
    public function configureCrud(): Crud
    {
        return parent::configureCrud()
            ->showEntityActionsInlined();
    }

    #[\Override]
    public function configureActions(): Actions
    {
        // Inherit parent configuration
        $actions = parent::configureActions();

        // Define cancel action with icon and styling
        $cancelAction = Action::new('cancel', 'Annuler', 'fa fa-times')
            ->linkToCrudAction(Action::INDEX)
            ->asWarningAction();

        // Apply to edit and create pages
        return $actions
            ->add(Crud::PAGE_EDIT, $cancelAction)
            ->add(Crud::PAGE_NEW, $cancelAction);
    }

    #[\Override]
    public function configureAssets(): Assets
    {
        return parent::configureAssets()
            ->addCssFile('styles/admin.css')
            ->addJsFile('scripts/admin.js');
    }
}
