<?php

namespace App\Grpc;

use App\Grpc\Training\GetQuestionRequest;
use App\Grpc\Training\GetQuestionResponse;
use App\Grpc\Training\Question as QuestionProto;
use App\Grpc\Training\SubmitAnswerRequest;
use App\Grpc\Training\SubmitAnswerResponse;
use App\Repository\Training\QuestionRepository;
use Spiral\RoadRunner\GRPC\ContextInterface;
use App\Service\Training\TrainingService as TrainingDomainService;
use Spiral\RoadRunner\GRPC\Exception\NotFoundException;

readonly class TrainingService implements TrainingServiceInterface
{
    public function __construct(
        private TrainingDomainService $service,
        private QuestionRepository    $questionRepository,
    ) {}

    public function GetQuestion(ContextInterface $ctx, GetQuestionRequest $request): GetQuestionResponse
    {
        if(!$q = $this->questionRepository->getRandomQuestion())
        {
            throw new NotFoundException("Question not found");
        }

        $questionProto = new QuestionProto();
        $questionProto->setId($q->getId());
        $questionProto->setTopic($q->getTopic());
        $questionProto->setText($q->getText());
        $questionProto->setPoints($q->getPoints());

        $response = new GetQuestionResponse();
        $response->setQuestion($questionProto);

        return $response;
    }

    public function SubmitAnswer(ContextInterface $ctx, SubmitAnswerRequest $request): SubmitAnswerResponse
    {
        // Пока хардкодим user id (для тестирования)
        $userId = 1;

        $result = $this->service->submitAnswer($userId, (int)$request->getQuestionId(), $request->getAnswer());

        $resp = new SubmitAnswerResponse();
        $resp->setScore($result['score']);
        $resp->setFeedback($result['feedback']);

        return $resp;
    }
}
