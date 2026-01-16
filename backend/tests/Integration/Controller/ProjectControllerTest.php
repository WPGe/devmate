<?php

namespace App\Tests\Integration\Controller;

use App\DataFixtures\ProjectFixture;
use App\DataFixtures\ProjectTaskFixture;
use App\Entity\Project;
use App\Tests\WebTestCaseWithAuth;
use Doctrine\Bundle\DoctrineBundle\Registry;

class ProjectControllerTest extends WebTestCaseWithAuth
{
    private int $projectId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->databaseTool->loadFixtures([
            ProjectTaskFixture::class,
        ]);

        /** @var Registry $registry */
        $registry = static::getContainer()->get('doctrine');
        $project = $registry
            ->getRepository(Project::class)
            ->findOneBy(['name' => 'Основы PHP']);

        $this->projectId = $project->getId();
    }

    /**
     * Тест получения списка всех проектов
     */
    public function testListProjectsWithoutFilters(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/projects',
            $token
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('data', $responseData);
        $this->assertIsArray($responseData['data']);
        $this->assertGreaterThan(0, count($responseData['data']));
    }

    /**
     * Тест получения списка всех проектов
     */
    public function testProjectWithSkills(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/projects/' . $this->projectId,
            $token
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('data', $responseData);
        $this->assertIsArray($responseData['data']);
        $this->assertArrayHasKey('skills', $responseData['data']);
        $this->assertIsArray($responseData['data']['skills']);
        $this->assertGreaterThan(0, count($responseData['data']['skills']));
    }

    /**
     * Тест получения списка всех проектов
     */
    public function testProjectWithTasks(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/projects/' . $this->projectId,
            $token
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('data', $responseData);
        $this->assertIsArray($responseData['data']);
        $this->assertArrayHasKey('skills', $responseData['data']);
        $this->assertIsArray($responseData['data']['tasks']);
        $this->assertGreaterThan(0, count($responseData['data']['tasks']));
    }
}
