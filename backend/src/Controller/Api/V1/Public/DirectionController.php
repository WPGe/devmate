<?php

namespace App\Controller\Api\V1\Public;

use App\Entity\User;
use App\Service\DirectionService;
use App\Service\ProjectService;
use App\Service\SkillService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/directions', name: 'api.v1.directions.')]
class DirectionController extends AbstractController
{
    public function __construct(
        private readonly DirectionService $directionService,
        private readonly SkillService     $skillService,
        private readonly ProjectService   $projectService,
    )
    {
    }

    /**
     * GET /api/v1/directions
     *
     * Получить список всех направлений с прогрессом пользователя
     */
    #[Route('', name: 'list', methods: ['GET'])]
    #[IsGranted("ROLE_USER")]
    public function list(): JsonResponse
    {
        try
        {
            /** @var User $user */
            $user = $this->getUser();
            $directions = $this->directionService->getAllDirectionsWithUserProgress($user);

            return $this->json([
                'data' => $directions,
            ]);
        }
        catch(\Exception $e)
        {
            return $this->json(
                ['error' => ['message' => $e->getMessage()]],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    #[Route('/{directionId}/skills', name: 'skills', methods: ['GET'])]
    #[IsGranted("ROLE_USER")]
    public function getSkills(
        int     $directionId,
        Request $request,
    ): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        $withProgress = $request->query->getBoolean('withProgress', true);

        $skills = $this->skillService->getSkillsByDirection($directionId, $user, $withProgress);

        return $this->json(['data' => $skills]);
    }

    /**
     * Получить проекты для направления обучения
     *
     * GET /api/v1/directions/{directionId}/projects
     */
    #[Route('/directions/{directionId}/projects', requirements: ['directionId' => '\d+'], methods: ['GET'])]
    #[IsGranted("ROLE_USER")]
    public function getByDirection(
        int                  $directionId,
        Request              $request,
        #[CurrentUser] ?User $user,
    ): JsonResponse
    {
        $withProgress = $request->query->getBoolean('withProgress');

        $projects = $this->projectService->getProjects(
            directionId: $directionId,
            user: $user,
            withProgress: $withProgress,
        );

        return $this->json([
            'status' => 'success',
            'data'   => $projects['projects'],
        ]);
    }

    #[Route('/ping', name: 'ping', methods: ['GET'])]
    public function ping(): JsonResponse
    {
        return $this->json([
            'status'  => 'ok',
            'message' => 'Directions controller is working',
        ]);
    }
}
