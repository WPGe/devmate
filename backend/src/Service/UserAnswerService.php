<?php

namespace App\Service;

use App\DTO\Response\UserAnswerResponse;
use App\Entity\Question;
use App\Entity\User;
use App\Entity\UserAnswer;
use App\Entity\UserProgress;
use App\Repository\UserAnswerRepository;
use App\Repository\UserProgressRepository;
use App\Service\Builder\UserAnswerResponseBuilder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

readonly class UserAnswerService
{
    public function __construct(
        private OllamaAnswerVerifier   $ollamaVerifier,
        private UserAnswerRepository   $userAnswerRepository,
        private UserProgressRepository $userProgressRepository,
        private EntityManagerInterface $entityManager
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

        $isCorrect = $aiResult['score'] >= UserProgress::CORRECT_USER_SCORE;

        if(!$answer = $this->userAnswerRepository->findByUserAndQuestion($user, $question))
        {
            $answer = new UserAnswer();
            $answer->setUser($user);
            $answer->setQuestion($question);
        }

        $oldXp = $answer->getXpEarned();

        $answer->setUserAnswer($userAnswer);
        $answer->setCorrect($isCorrect);
        $answer->setAiScore($aiResult['score']);
        $answer->setAiFeedback($aiResult['feedback']);
        $answer->setAiExplanation($aiResult['explanation'] ?? '');
        $answer->setAnsweredAt(new \DateTime());

        $newXp = intval($question->getXpReward() / 100 * $aiResult['score']);
        $answer->setXpEarned($newXp);

        if(!$userProgress = $this->userProgressRepository->findByUserAndSkill($user, $skill))
        {
            $userProgress = new UserProgress();
            $userProgress->setUser($user);
            $userProgress->setSkill($skill);
        }

        if(($diffXp = $newXp - $oldXp) > 0)
        {
            $userProgress->setXpEarned($userProgress->getXpEarned() + $diffXp);

            if($skill->getXpReward() === $userProgress->getXpEarned())
            {
                $userProgress->setStatus(UserProgress::STATUS_COMPLETED);
                $userProgress->setCompletedAt(new \DateTime());
            }
            else
            {
                $userProgress->setStatus(UserProgress::STATUS_IN_PROGRESS);
            }

            $this->entityManager->persist($answer);
            $this->entityManager->persist($userProgress);
            $this->entityManager->flush();
        }

        return UserAnswerResponseBuilder::build($answer);
    }
}
