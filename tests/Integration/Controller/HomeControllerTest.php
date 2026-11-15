<?php

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace App\Tests\Integration\Controller;

use App\Entity\PageInfo;
use App\Enum\PageCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client        = static::createClient();
        $this->entityManager = static::getContainer()->get('doctrine.orm.entity_manager');

        static::getContainer()->getParameter('kernel.project_dir');

        $this->createRequiredPages();
    }

    /**
     * Test that homepage is successful.
     */
    public function testHomepageIsSuccessful(): void
    {
        // Execute a GET request on the homepage URL
        $this->client->request('GET', '/');

        // Assert that the HTTP response is a success (2xx)
        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('div.main');
    }

    public function testIndexPageIsSuccessful(): void
    {
        $this->client->request('GET', '/');
        $this->assertResponseIsSuccessful();
    }

    // /**
    //  * Test admin zone is protected and redirects anonymous users.
    //  */
    // public function testAdminZoneIsProtected(): void
    // {
    //     $this->client->request('GET', '/backstage');

    //     // Check anonymous user is redirected (usually to /login)
    //     $this->assertResponseRedirects();
    // }

    /**
     * Create on the fly the minimal structures in your test database
     * to prevent controller loops from crashing.
     */
    private function createRequiredPages(): void
    {
        // Example to force a page in the navigation list if your test database is empty:
        $pageRepo = $this->entityManager->getRepository(PageInfo::class);
        if (null === $pageRepo->findOneBy(['technicalName' => 'experience'])) {
            $page = new PageInfo()
                ->setTitle('Expérience')
                ->setTechnicalName('experience')
                ->setCategory(PageCategory::CAREER)
                ->setSubtitle('Du code au produit : mon parcours en mouvement')
                ->setSlug('experience')
                ->setTagline('Construire')
                ->setQuote('Le meilleur moyen de prédire l\'avenir, c\'est de le créer.')
                ->setInHeader(true)
                ->setPublished(true);
            $this->entityManager->persist($page);
            $this->entityManager->flush();
        }
    }
}
