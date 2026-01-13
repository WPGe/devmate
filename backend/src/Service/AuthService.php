<?php

namespace App\Service;

use App\DTO\Request\LoginRequest;
use App\DTO\Request\RegisterRequest;
use App\DTO\Response\LoginResponse;
use App\DTO\Response\UserResponse;
use App\Entity\User;
use App\Exception\InvalidCredentialsException;
use App\Exception\UserAlreadyExistsException;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

class AuthService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly PasswordHasherFactoryInterface $passwordHasherFactory,
        private readonly JWTTokenManagerInterface $tokenManager,
        private readonly EntityManagerInterface $entityManager,
    )
    {
    }

    public function register(RegisterRequest $request): UserResponse
    {
        if($this->userRepository->findOneBy(['email' => $request->email])) {
            throw new UserAlreadyExistsException($request->email);
        }

        $user = new User();
        $user->setEmail($request->email);
        $user->setName($request->name);

        $passwordHasher = $this->passwordHasherFactory->getPasswordHasher(User::class);
        $user->setPassword($passwordHasher->hash($request->password));

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $this->buildUserResponse($user);
    }

    public function login(LoginRequest $request): LoginResponse
    {
        $user = $this->userRepository->findOneBy(['email' => $request->email]);
        if(!$user) {
            throw new InvalidCredentialsException();
        }

        $passwordHasher = $this->passwordHasherFactory->getPasswordHasher(User::class);
        if(!$passwordHasher->verify($user->getPassword(), $request->password)) {
            throw new InvalidCredentialsException();
        }

        $token = $this->tokenManager->create($user);

        return new LoginResponse(
            $token,
            $this->buildUserResponse($user),
        );
    }

    private function buildUserResponse(User $user): UserResponse
    {
        return new UserResponse(
            $user->getId(),
            $user->getEmail(),
            $user->getName(),
        );
    }
}
