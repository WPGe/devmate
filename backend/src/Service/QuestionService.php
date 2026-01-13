<?php

namespace App\Service;

use App\Entity\Question;
use App\Entity\User;
use App\Entity\UserAnswer;
use App\Repository\QuestionRepository;
use App\Repository\SkillRepository;
use App\Repository\UserAnswerRepository;
use App\Service\Builder\QuestionResponseBuilder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class QuestionService
{
    public function __construct(
        private readonly QuestionRepository      $questionRepository,
        private readonly UserAnswerRepository    $userAnswerRepository,
        private readonly EntityManagerInterface  $entityManager,
        private readonly OllamaAnswerVerifier    $ollamaAnswerVerifier,
        private readonly QuestionResponseBuilder $responseBuilder,
        private readonly SkillRepository         $skillRepository,
    )
    {
    }

    public function getQuestionsBySkill(
        int   $skillId,
        ?User $user = NULL,
        bool  $withProgress = false,
    ): array
    {
        if(!$skill = $this->skillRepository->findById($skillId))
        {
            throw new NotFoundHttpException('Skill not found');
        }

        $questions = $this->questionRepository->findBySkillWithOptions(
            $skill->getId(),
            $user?->getId(),
            $withProgress
        );

        return $this->responseBuilder->buildQuestionList($questions, $withProgress);
    }

    public function getQuestionWithoutAnswer(User $user, int $skillId): ?Question
    {
        $questions = $this->getQuestionsBySkill($skillId);

        foreach($questions as $question)
        {
            $answered = $this->userAnswerRepository->findByUserAndQuestion($user, $question);
            if(!$answered)
            {
                return $question;
            }
        }

        return NULL;
    }

    public function submitAnswer(User $user, Question $question, string $userAnswer): array
    {
        $aiResult = $this->ollamaAnswerVerifier->verify(
            $question->getQuestion(),
            $question->getCorrectAnswer(),
            $userAnswer
        );

        $isCorrect = $aiResult['score'] >= 70;

        // Сохраняем ответ
        $answer = $this->userAnswerRepository->findByUserAndQuestion($user, $question)
            ?? new UserAnswer();

        $answer->setUserAnswer($userAnswer);
        $answer->setAnsweredAt(new \DateTime());


        $answer->setAiScore($aiResult['score']);
        $answer->setAiFeedback($aiResult['feedback']);

        $this->entityManager->persist($answer);
        $this->entityManager->flush();

        return [
            'is_correct'     => $isCorrect,
            'xp_earned'      => $isCorrect ? $question->getXpReward():0,
            'correct_answer' => $question->getCorrectAnswer(),
            'ai_score'       => $aiResult['score'],
            'ai_feedback'    => $aiResult['feedback'],
        ];
    }

    private function checkAnswer(Question $question, string $userAnswer): bool
    {
        $type = $question->getType();
        $correctAnswer = $question->getCorrectAnswer();

        switch($type)
        {
            case Question::TYPE_TEXT:
                // Простое текстовое сравнение (можно добавить fuzzy matching)
                return strtolower(trim($userAnswer)) === strtolower(trim($correctAnswer));

            case Question::TYPE_MULTIPLE_CHOICE:
                // Сравниваем с вариантом ответа
                return strtolower(trim($userAnswer)) === strtolower(trim($correctAnswer));

            case Question::TYPE_CHECKBOX:
                // Для чекбоксов сравниваем JSON массивы
                $userArray = json_decode($userAnswer, true);
                $correctArray = json_decode($correctAnswer, true);
                return $userArray === $correctArray;

            case Question::TYPE_SQL:
                // SQL запросы проверяются по-другому (отдельный сервис)
                return false;

            default:
                return false;
        }
    }

    public function getSkillCompletionPercentage(User $user, int $skillId): int
    {
        $questions = $this->getQuestionsBySkill($skillId);
        $totalQuestions = count($questions);

        if($totalQuestions === 0)
        {
            return 0;
        }

        $correctAnswers = $this->userAnswerRepository->countCorrectAnswersBySkill($user, $skillId);

        return (int)round(($correctAnswers / $totalQuestions) * 100);
    }
}
