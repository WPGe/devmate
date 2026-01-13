<?php

namespace App\Service\Training;

use App\OldEntityes\Answer;
use App\OldEntityes\UserProgress;
use App\Repository\Training\QuestionRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Spiral\Core\Exception\Container\NotFoundException;

readonly class TrainingService
{
    public function __construct(
        private QuestionRepository     $questions,
        private UserRepository     $users,
        private EntityManagerInterface $em,
    ) {}

    public function checkAnswer(int $questionId, string $userAnswer): array
    {
        if(!$question = $this->questions->findOneById($questionId))
        {
            throw new NotFoundException("Question not found");
        }

        $ideal = mb_strtolower(trim($question->getIdealAnswer() ?? ''));

        $user = mb_strtolower(trim($userAnswer));

        // similarity
        $distance = levenshtein($ideal, $user);
        $maxLen = max(strlen($ideal), strlen($user));
        $similarity = $maxLen > 0 ? (1 - $distance / $maxLen) * 100 : 0;

        // keywords score
        $keywords = $question->getKeywords() ?? [];
        $matches = count(array_filter($keywords, fn($w) => str_contains($user, mb_strtolower($w))));
        $keywordScore = count($keywords) ? ($matches / count($keywords)) * 100 : 0;

        // final score
        $score = (int)(($similarity * 0.7) + ($keywordScore * 0.3));

        $feedback = $this->buildFeedback($score, $keywords);

        return [
            'score' => $score,
            'feedback' => $feedback,
        ];
    }

    /**
     * Сохраняем ответ + прогресс. Возвращаем тот же массив (score, feedback).
     * userId и questionId — int.
     */
    public function submitAnswer(int $userId, int $questionId, string $userAnswer): array
    {
        $user = $this->users->find($userId);
        if (!$user) {
            throw new NotFoundException("User #$userId not found");
        }

        $question = $this->questions->findOneById($questionId);
        if (!$question) {
            throw new NotFoundException("Question #$questionId not found");
        }

        $result = $this->checkAnswer($questionId, $userAnswer);
        $score = (int) ($result['score'] ?? 0);
        $feedback = (string) ($result['feedback'] ?? '');

        // 3. Сохраняем Answer (историю ответа)
        $answer = new Answer();
        $answer->setUser($user);
        $answer->setQuestion($question);
        $answer->setText($userAnswer);
        $answer->setScore($score);
        $answer->setFeedback($feedback);
        $answer->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($answer);

        // 4. Обновляем / создаём UserProgress для темы вопроса (минимальная логика)
        $topic = $question->getTopic() ?? 'default';
        $upRepo = $this->em->getRepository(UserProgress::class);

        /** @var UserProgress|null $progress */
        $progress = $upRepo->findOneBy(['user' => $user, 'topic' => $topic]);

        if (!$progress) {
            $progress = new UserProgress();
            $progress->setUser($user);
            $progress->setTopic($topic);
            $progress->setLevel(1);
            $progress->setExp(0);
            $progress->setStreakDays(0);
            $progress->setAnsweredToday(false);
            $this->em->persist($progress);
        }

        // Простейшая формула: прибавляем score к exp (на будущее можно менять)
        $newExp = (($progress->getExp() ?? 0) + $score);
        $progress->setExp($newExp);

        // Обновляем глоб. user.lastAnswerAt / streakDays если есть свойства
        if (method_exists($user, 'setLastAnswerAt')) {
            $user->setLastAnswerAt(new \DateTimeImmutable());
            $this->em->persist($user);
        }

        // 5. Сохраняем в БД атомарно
        $this->em->flush();

        // 6. Возвращаем прежний формат (score, feedback)
        return ['score' => $score, 'feedback' => $feedback];
    }

    private function buildFeedback(int $score, array $keywords): string
    {
        return match (true) {
            $score > 85 => "Отлично! Ответ почти идеален.",
            $score > 60 => "Хорошо, но можно улучшить. Важно упомянуть: " . implode(', ', $keywords),
            default => "Слабый ответ. Попробуй раскрыть основные тезисы и привести примеры.",
        };
    }
}
