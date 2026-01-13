<?php

namespace App\Tests;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Liip\TestFixturesBundle\Services\DatabaseToolCollection;
use Liip\TestFixturesBundle\Services\DatabaseTools\AbstractDatabaseTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;

class WebTestCaseWithAuth extends WebTestCase
{
    protected KernelBrowser $client;
    protected AbstractDatabaseTool $databaseTool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = static::createClient();

        /** @var DatabaseToolCollection $toolCollection */
        $toolCollection = static::getContainer()->get(DatabaseToolCollection::class);
        $this->databaseTool = $toolCollection->get();
    }

    /**
     * Авторизоваться пользователем из фикстур UserFixture
     */
    protected function loginFromFixture(
        string $email = 'test@test.com',
        string $password = 'test'
    ): string {
        return $this->login($email, $password);
    }

    /**
     * Авторизоваться администратором из фикстур
     */
    protected function loginAdminFromFixture(string $password = 'admin123'): string
    {
        return $this->login('admin@example.com', $password);
    }

    /**
     * Создать НОВГО пользователя (не из фикстур) и получить JWT токен
     */
    protected function createUserAndLogin(
        string $email = 'test@example.com',
        string $password = 'password123',
        string $name = 'Test User',
        array $roles = ['ROLE_USER'],
    ): string {
        $this->createUser($email, $password, $name, $roles);
        return $this->login($email, $password);
    }

    /**
     * Создать пользователя в БД (не из фикстур)
     *
     * ⚠️ Используй это ТОЛЬКО если нужны уникальные данные для теста
     * Для стандартных пользователей используй фикстуры и loginFromFixture()
     */
    protected function createUser(
        string $email = 'test@example.com',
        string $password = 'password123',
        string $name = 'Test User',
        array $roles = ['ROLE_USER'],
    ): User {
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $passwordHasher = self::getContainer()
            ->get(PasswordHasherFactoryInterface::class)
            ->getPasswordHasher(User::class);

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($passwordHasher->hash($password));
        $user->setName($name);
        $user->setRoles($roles);

        $em->persist($user);
        $em->flush();

        return $user;
    }

    protected function login(
        string $email = 'test@example.com',
        string $password = 'password123'
    ): string {
        $this->client->request(
            'POST',
            '/api/v1/auth/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => $email,
                'password' => $password,
            ])
        );

        $response = $this->client->getResponse();

        if ($response->getStatusCode() !== 200) {
            throw new \RuntimeException(
                sprintf(
                    'Failed to login with email "%s". Status: %d, Response: %s',
                    $email,
                    $response->getStatusCode(),
                    $response->getContent()
                )
            );
        }

        $data = json_decode($response->getContent(), true);

        if (!isset($data['data']['token'])) {
            throw new \RuntimeException('No token in response');
        }

        return $data['data']['token'];
    }

    /**
     * Сделать авторизованный запрос
     */
    protected function requestWithAuth(
        string $method,
        string $uri,
        string $token,
        array $data = [],
        array $options = [],
    ): void {
        $defaultOptions = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_AUTHORIZATION' => "Bearer {$token}",
        ];

        $this->client->request(
            $method,
            $uri,
            [],
            [],
            array_merge($defaultOptions, $options),
            !empty($data) ? json_encode($data) : null
        );
    }

    /**
     * Получить авторизованного пользователя
     */
    protected function getCurrentUser(string $token): array
    {
        $this->requestWithAuth('GET', '/api/v1/auth/me', $token);
        $this->assertResponseIsSuccessful();

        return json_decode($this->client->getResponse()->getContent(), true)['data'];
    }
}
