<?php
declare(strict_types=1);

namespace App\Tests\Integration\Controller;

use App\DataFixtures\QuestionFixture;
use App\Tests\WebTestCaseWithAuth;

class DirectionControllerTest extends WebTestCaseWithAuth
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->databaseTool->loadFixtures([
            QuestionFixture::class,
        ]);
    }

    public function testGetDirectionsListReturnsSuccessfully(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/directions',
            $token
        );

        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $response = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($response);
        $this->assertArrayHasKey('data', $response);
        $this->assertIsArray($response['data']);

        $this->assertGreaterThanOrEqual(0, count($response['data']));

        $direction = $response['data'][0];
        $this->assertArrayHasKey('id', $direction);
        $this->assertArrayHasKey('name', $direction);
        $this->assertArrayHasKey('description', $direction);
        $this->assertArrayHasKey('skillCount', $direction);
        $this->assertArrayHasKey('userProgressPercentage', $direction);
        $this->assertArrayHasKey('createdAt', $direction);

        $this->assertEquals('PHP Development', $direction['name']);
        $this->assertIsInt($direction['id']);
        $this->assertIsInt($direction['skillCount']);
        $this->assertIsInt($direction['userProgressPercentage']);
        $this->assertIsArray($direction['createdAt']);
    }

    public function testGetSkillsWithProgress(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/directions/1/skills?withProgress=true',
            $token
        );

        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $response = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($response);
        $this->assertArrayHasKey('data', $response);
        $this->assertIsArray($response['data']);

        $skill = $response['data'][0];
        $this->assertArrayHasKey('progress', $skill);
        $this->assertIsArray($skill['progress']);
    }

    public function testGetSkillsWithoutProgress(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/directions/1/skills',
            $token
        );

        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $response = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($response);
        $this->assertArrayHasKey('data', $response);
        $this->assertIsArray($response['data']);

        $skill = $response['data'][0];
        $this->assertArrayHasKey('progress', $skill);
        $this->assertSame(null, $skill['progress']);
    }

    /**
     * @test
     */
    public function testPingReturnsOk(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'GET',
            '/api/v1/directions/ping',
            $token
        );

        echo "\n\nPING Status: " . $this->client->getResponse()->getStatusCode();
        echo "\nPING Response: " . $this->client->getResponse()->getContent();

        $this->assertResponseStatusCodeSame(200);
    }
}
