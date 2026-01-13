<?php

namespace App\Controller\Api\V1\Public;

use App\DTO\Request\SubmitAnswerRequest;
use App\Entity\User;
use App\Repository\QuestionRepository;
use App\Service\UserAnswerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/questions', name: 'api.v1.questions.')]
class QuestionController extends AbstractController
{
    public function __construct(
        private readonly UserAnswerService $userAnswerService,
        private readonly QuestionRepository $questionRepository,
    ) {}

    /**
     * POST /api/v1/questions/{questionId}/answers
     *
     * Проверить ответ пользователя на вопрос
     */
    #[Route('/{questionId}/answers', name: 'submit_answer', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function submitAnswer(int $questionId, Request $request): JsonResponse
    {
        try {
            $question = $this->questionRepository->find($questionId);
            if (!$question) {
                throw new NotFoundHttpException('Question not found');
            }

            /** @var User $user */
            $user = $this->getUser();

            $data = json_decode($request->getContent(), true);

            if (!isset($data['userAnswer']) || !is_string($data['userAnswer'])) {
                throw new BadRequestHttpException(
                    'userAnswer is required and must be a string'
                );
            }

            $submitAnswerRequest = new SubmitAnswerRequest($data['userAnswer']);

            $userAnswerResponse = $this->userAnswerService->submitAnswer(
                $user,
                $question,
                $submitAnswerRequest->userAnswer
            );

            return $this->json(['data' => $userAnswerResponse], Response::HTTP_OK);
        } catch (NotFoundHttpException $e) {
            return $this->json(
                ['error' => ['message' => $e->getMessage()]],
                Response::HTTP_NOT_FOUND
            );
        } catch (BadRequestHttpException $e) {
            return $this->json(
                ['error' => ['message' => $e->getMessage()]],
                Response::HTTP_BAD_REQUEST
            );
        } catch (\Exception $e) {
            return $this->json(
                ['error' => ['message' => $e->getMessage()]],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
