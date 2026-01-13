<?php

namespace App\Service;

use App\DTO\Response\UserAnswerResponse;
use App\Entity\Question;
use App\Entity\User;
use App\Entity\UserAnswer;
use App\Repository\UserAnswerRepository;
use App\Service\Builder\UserAnswerResponseBuilder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

readonly class UserAnswerService
{
    public function __construct(
        private OllamaAnswerVerifier      $ollamaVerifier,
        private UserAnswerRepository      $userAnswerRepository,
        private UserAnswerResponseBuilder $responseBuilder,
        private EntityManagerInterface    $entityManager
    )
    {
    }

    public function submitAnswer(
        User     $user,
        Question $question,
        string   $userAnswer,
    ): UserAnswerResponse
    {
        if(empty($userAnswer))
        {
            throw new BadRequestHttpException('User Answer cannot be empty');
        }

        $skill = $question->getSkill();
        $direction = $skill->getDirection();

        $aiResult = $this->ollamaVerifier->verify(
            question: $question->getQuestion(),
            expectedAnswer: $question->getCorrectAnswer(),
            userAnswer: $userAnswer,
            directionName: $direction->getName(),
            skillName: $skill->getName(),
        );

        $isCorrect = $aiResult['score'] >= 70;

        $answer = $this->userAnswerRepository->findByUserAndQuestion($user, $question);

        if(!$answer)
        {
            $answer = new UserAnswer();
            $answer->setUser($user);
            $answer->setQuestion($question);
        }

        $answer->setUserAnswer($userAnswer);
        $answer->setCorrect($isCorrect);
        $answer->setAiScore($aiResult['score']);
        $answer->setAiFeedback($aiResult['feedback']);
        $answer->setAiExplanation($aiResult['explanation'] ?? '');
        $answer->setAnsweredAt(new \DateTime());

        $this->entityManager->persist($answer);
        $this->entityManager->flush();

        return $this->responseBuilder->build($answer);
    }
}
