<?php

namespace App\Tests\Integration\Controller;

use App\DataFixtures\QuestionFixture;
use App\Entity\Question;
use App\Tests\WebTestCaseWithAuth;
use Doctrine\Bundle\DoctrineBundle\Registry;
use Liip\TestFixturesBundle\Services\DatabaseTools\AbstractDatabaseTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

class QuestionControllerTest extends WebTestCaseWithAuth
{
    protected AbstractDatabaseTool $databaseTool;
    protected KernelBrowser $client;
    private int $questionId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->databaseTool->loadFixtures([
            QuestionFixture::class,
        ]);

        /** @var Registry $registry */
        $registry = static::getContainer()->get('doctrine');
        $question = $registry
            ->getRepository(Question::class)
            ->findOneBy(['question' => 'What is an array?']);

        $this->questionId = $question->getId();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        unset($this->databaseTool);
        unset($this->client);
    }

    public function testSubmitAnswerWithCorrectAnswer(): void
    {
        $token = $this->loginFromFixture();

        $this->requestWithAuth(
            'POST',
            '/api/v1/questions/' . $this->questionId . '/answers',
            $token,
            ['userAnswer' => 'A list of elements'],
            ['CONTENT_TYPE' => 'application/json']
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $responseData);

        $data = $responseData['data'];
        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('userAnswer', $data);
        $this->assertArrayHasKey('isCorrect', $data);
        $this->assertArrayHasKey('aiScore', $data);
        $this->assertArrayHasKey('aiFeedback', $data);
        $this->assertArrayHasKey('answeredAt', $data);

        $this->assertSame('A list of elements', $data['userAnswer']);
    }
}
