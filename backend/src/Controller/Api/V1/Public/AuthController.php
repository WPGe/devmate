<?php

namespace App\Controller\Api\V1\Public;

use App\DTO\Request\LoginRequest;
use App\DTO\Request\RegisterRequest;
use App\DTO\Response\UserResponse;
use App\Entity\User;
use App\Exception\InvalidCredentialsException;
use App\Exception\UserAlreadyExistsException;
use App\Service\AuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/auth', name: 'api.v1.auth.')]
class AuthController extends AbstractController
{
    public function __construct(
        private readonly AuthService $authService,
    )
    {
    }

    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $registerRequest = new RegisterRequest(
                $data['email'],
                $data['password'],
                $data['name']
            );
            $user = $this->authService->register($registerRequest);
            return new JsonResponse(['data' => $user], Response::HTTP_CREATED);
        } catch(UserAlreadyExistsException $e) {
            return $this->json(
                ['error' => ['message' => 'User already exists']],
                Response::HTTP_CONFLICT
            );
        }
    }

    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        try
        {
            $data = json_decode($request->getContent(), true);
            $loginRequest = new LoginRequest(
                $data['email'],
                $data['password']
            );
            $response = $this->authService->login($loginRequest);
            return $this->json(['data' => $response], Response::HTTP_OK);
        } catch(InvalidCredentialsException $e) {
            return $this->json(
                ['error' => ['message' => 'Invalid credentials']],
                Response::HTTP_UNAUTHORIZED
            );
        }
    }

    #[Route('/me', name: 'me', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function me(): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'Not authenticated'], 401);
        }

        return $this->json([
            'data' => new UserResponse(
                $user->getId(),
                $user->getEmail(),
                $user->getName()
            ),
        ]);
    }
}
