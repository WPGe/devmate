<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;

class UserFixture extends Fixture
{
    public const USER_REFERENCE = 'user-test';
    public const ADMIN_REFERENCE = 'user-admin';

    public function __construct(
        private readonly PasswordHasherFactoryInterface $passwordHasherFactory,
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $hasher = $this->passwordHasherFactory->getPasswordHasher(User::class);

        $user = new User();
        $user->setName('test');
        $user->setEmail('test@test.com');
        $user->setPassword($hasher->hash('test'));
        $manager->persist($user);
        $this->addReference(self::USER_REFERENCE, $user);

        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setName('Admin');
        $admin->setPassword($hasher->hash('admin123'));
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);

        $manager->persist($admin);
        $this->addReference(self::ADMIN_REFERENCE, $admin);

        $manager->flush();
    }
}
