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

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Google\GoogleAuthenticatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * « Double authentification » page of the admin.
 *
 * Displaying the page (GET) never writes to the database. Two POST forms, protected by CSRF:
 * - "generate" creates the secret when the user has none yet;
 * - "reveal" shows the secret after the password is confirmed, in that response only.
 *
 * The forms target the route through ea_url().setRoute() to keep the EasyAdmin context.
 */
#[IsGranted('ROLE_ADMIN')]
final class ProfileController extends AbstractController
{
    public function __construct(
        private readonly AdminUrlGenerator $adminUrlGenerator,
    ) {
    }

    #[Route('/backstage/profile', name: 'admin_profile', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        GoogleAuthenticatorInterface $googleAuthenticator,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
    ): Response {
        /** @var User $user */
        $user      = $this->getUser();
        $secretKey = null;

        if ($request->isMethod('POST')) {
            $action = $request->request->getString('action');

            if (!$this->isCsrfTokenValid('profile_' . $action, $request->request->getString('_token'))) {
                $this->addFlash('danger', 'Le formulaire a expiré, merci de réessayer.');

                return $this->redirectToProfile();
            }

            if ('generate' === $action && !$user->isGoogleAuthenticatorEnabled()) {
                $user->setGoogleAuthenticatorSecret($googleAuthenticator->generateSecret());
                $entityManager->flush();
                $this->addFlash('success', 'Clé générée : affiche-la pour l’ajouter à ton application.');

                return $this->redirectToProfile();
            }

            if ('reveal' === $action) {
                if (!$passwordHasher->isPasswordValid($user, $request->request->getString('password'))) {
                    $this->addFlash('danger', 'Mot de passe incorrect.');

                    return $this->redirectToProfile();
                }

                // Shown in this response only: reloading the page hides it again
                $secretKey = trim(chunk_split((string) $user->getGoogleAuthenticatorSecret(), 4, ' '));
            }
        }

        $response = $this->render('admin/profile.html.twig', [
            'user'      => $user,
            'enabled'   => $user->isGoogleAuthenticatorEnabled(),
            'secretKey' => $secretKey,
        ]);

        // The page may contain the secret: never cache it
        $response->headers->set('Cache-Control', 'no-store');

        return $response;
    }

    private function redirectToProfile(): RedirectResponse
    {
        return $this->redirect($this->adminUrlGenerator
            ->setDashboard(DashboardController::class)
            ->setRoute('admin_profile')
            ->generateUrl());
    }
}
