<?php

namespace App\Controller\Api\V1\Public;

use App\Entity\User;
use App\Service\ProjectService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/projects', name: 'api.v1.projects.')]
final class ProjectController extends AbstractController
{
    public function __construct(private readonly ProjectService $projectService)
    {
    }

    /**
     * Получить список всех проектов
     *
     * GET /api/v1/projects
     */
    #[Route('', name: 'list', methods: ['GET'])]
    #[IsGranted("ROLE_USER")]
    public function list(
        Request             $request,
        #[CurrentUser] User $user,
    ): JsonResponse
    {
        try
        {
            $withProgress = $request->query->getBoolean('withProgress');

            $projects = $this->projectService->getProjects(
                user: $user,
                withProgress: $withProgress,
            );

            return $this->json([
                'data' => $projects,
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

    /**
     * Получить один проект по ID
     *
     * GET /api/v1/projects/{id}
     */
    #[Route('/{id}', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted("ROLE_USER")]
    public function get(
        int                 $id,
        #[CurrentUser] User $user,
    ): JsonResponse
    {
        try
        {
            $project = $this->projectService->getProjectById(
                projectId: $id,
                user: $user,
                withTasks: true,
                withProgress: true,
                withSkills: true,
            );

            return $this->json([
                'data' => $project,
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
}
