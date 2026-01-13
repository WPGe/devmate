<?php

namespace App\Service\Builder;

use App\DTO\Response\QuestionResponse;
use App\DTO\Response\UserAnswerResponse;
use App\Entity\Question;

class QuestionResponseBuilder
{
	/**
	 * Построить список DTO вопросов из Doctrine сущностей
	 *
	 * @param Question[] $questions
	 * @param bool $withProgress
	 * @return QuestionResponse[]
	 */
	public function buildQuestionList(array $questions, bool $withProgress): array
	{
		return array_map(
			fn(Question $question) => $this->buildQuestion($question, $withProgress),
			$questions
		);
	}

	/**
	 * Построить один DTO вопроса
	 *
	 * @param Question $question
	 * @param bool $withProgress
	 * @return QuestionResponse
	 */
	public function buildQuestion(Question $question, bool $withProgress): QuestionResponse
	{
		$userAnswer = null;

		if ($withProgress) {
			$userAnswers = $question->getUserAnswers();
			if (!$userAnswers->isEmpty()) {
				$answer = $userAnswers->first();
				$userAnswer = new UserAnswerResponse(
					$answer->getId(),
					$answer->getUserAnswer(),
					$answer->isCorrect(),
					$answer->getAiScore(),
					$answer->getAiFeedback(),
					$answer->getAiExplanation(),
					$answer->getAnsweredAt(),
				);
			}
		}

		return new QuestionResponse(
			$question->getId(),
			$question->getSkill()->getId(),
			$question->getType(),
			$question->getQuestion(),
			$question->getOptions(),
			$question->getPosition(),
			$question->getXpReward(),
			$question->getCreatedAt(),
			$userAnswer,
		);
	}
}
