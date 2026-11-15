<?php

declare(strict_types=1);

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace App\Tests\Integration\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Access to the admin (/backstage): see docs/ADMIN.md § Access and authentication.
 *
 * loginUser() authenticates the user directly, without the login form:
 * the 2FA step is therefore not triggered here.
 */
final class AdminAccessTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client        = self::createClient();
        $this->entityManager = self::getContainer()->get('doctrine.orm.entity_manager');
    }

    public function testAnonymousUserIsRedirectedToLogin(): void
    {
        $this->client->request('GET', '/backstage');

        $this->assertResponseRedirects();
        $this->assertStringEndsWith('/login', (string) $this->client->getResponse()->headers->get('Location'));
    }

    public function testUserWithoutAdminRoleIsForbidden(): void
    {
        $this->client->loginUser($this->createUser('user@portfolio.test', []));

        $this->client->request('GET', '/backstage');

        $this->assertResponseStatusCodeSame(403);
    }

    public function testAdminSeesTheDashboardAndTheTwoFactorPage(): void
    {
        $this->client->loginUser($this->createUser('admin@portfolio.test', ['ROLE_ADMIN']));

        $this->client->request('GET', '/backstage');
        $this->assertResponseIsSuccessful();

        // Custom page: reached through the dashboard to get the EasyAdmin context
        $this->client->request('GET', '/backstage?routeName=admin_profile');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('#main', 'Double Authentification');
        $this->assertSelectorExists('input[name="password"]');
    }

    /**
     * @param list<string> $roles
     */
    private function createUser(string $email, array $roles): User
    {
        $user = new User()
            ->setEmail($email)
            ->setRoles($roles)
            ->setPassword('any_hash')
            ->setGoogleAuthenticatorSecret('TESTSECRETTESTSECRET');

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }
}
