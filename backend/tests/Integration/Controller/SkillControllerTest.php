<?php

namespace App\Tests\Integration\Controller;

use App\DataFixtures\QuestionFixture;
use App\Entity\Question;
use App\Entity\Skill;
use App\Tests\WebTestCaseWithAuth;
use Doctrine\Bundle\DoctrineBundle\Registry;
use Liip\TestFixturesBundle\Services\DatabaseTools\AbstractDatabaseTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

class SkillControllerTest extends WebTestCaseWithAuth
{
    protected AbstractDatabaseTool $databaseTool;
    protected KernelBrowser $client;
    private int $skillId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->databaseTool->loadFixtures([
            QuestionFixture::class,
        ]);

        /** @var Registry $registry */
        $registry = static::getContainer()->get('doctrine');
        $skill = $registry
            ->getRepository(Skill::class)
            ->findOneBy(['name' => 'Arrays']);

        $this->skillId = $skill->getId();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        unset($this->databaseTool);
        unset($this->client);
    }

    public function testGetQuestionsWithoutProgress(): void
    {
        $token = $this->loginFromFixture();
        $this->requestWithAuth(
            'GET',
            '/api/v1/skills/' . $this->skillId . '/questions',
            $token
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('data', $responseData);
        $this->assertIsArray($responseData['data']);
        $this->assertCount(2, $responseData['data']);

        $question1 = $responseData['data'][0];
        $this->assertSame(1, $question1['position']);
        $this->assertSame('What is an array?', $question1['question']);
        $this->assertSame(Question::TYPE_MULTIPLE_CHOICE, $question1['type']);
        $this->assertSame(10, $question1['xpReward']);
        $this->assertNull($question1['userAnswer']);
        $this->assertArrayNotHasKey('correctAnswer', $question1);

        $question2 = $responseData['data'][1];
        $this->assertSame(2, $question2['position']);
        $this->assertSame('How to create an array?', $question2['question']);
        $this->assertNull($question2['userAnswer']);
    }

    public function testGetQuestionsWithProgress(): void
    {
        $token = $this->loginFromFixture();
        $this->requestWithAuth(
            'GET',
            '/api/v1/skills/' . $this->skillId . '/questions?withProgress=true',
            $token
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('data', $responseData);
        $this->assertCount(2, $responseData['data']);

        $question1 = $responseData['data'][0];
        $this->assertNotNull($question1['userAnswer']);
        $this->assertIsArray($question1['userAnswer']);
        $this->assertSame('A', $question1['userAnswer']['userAnswer']);
        $this->assertTrue($question1['userAnswer']['isCorrect']);
        $this->assertSame(100, $question1['userAnswer']['aiScore']);
        $this->assertSame('Great answer!', $question1['userAnswer']['aiFeedback']);

        $question2 = $responseData['data'][1];
        $this->assertNull($question2['userAnswer']);
    }
}
