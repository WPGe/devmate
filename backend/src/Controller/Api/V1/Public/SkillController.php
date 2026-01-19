<?php

namespace App\Controller\Api\V1\Public;

use App\Entity\User;
use App\Service\QuestionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/skills', name: 'api.v1.skills.')]
class SkillController extends AbstractController
{
    public function __construct(
        private readonly QuestionService $questionService,
    )
    {
    }

    #[Route('/{skillId}/questions', name: 'questions', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function questions(
        int     $skillId,
        Request $request,
    ): JsonResponse
    {
        try
        {
            /** @var User $user */
            $user = $this->getUser();
            $withProgress = $request->query->getBoolean("withProgress", true);

            $questions = $this->questionService->getQuestionsBySkill(
                $skillId,
                $user,
                $withProgress
            );

            return $this->json(['data' => $questions]);
        }
        catch(NotFoundHttpException $e)
        {
            return $this->json([
                'error' => [
                    'message' => $e->getMessage(),
                    'test' => 'test'
                ],
                Response::HTTP_NOT_FOUND,
            ]);
        }
        catch(\Exception $e)
        {
            return $this->json([
                ['error' => [
                    'message' => $e->getMessage(),
                    'stacktrace' => $e->getTrace(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]],
                Response::HTTP_INTERNAL_SERVER_ERROR,
            ]);
        }
    }
}
