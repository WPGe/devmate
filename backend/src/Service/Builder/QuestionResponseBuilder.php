<?php

namespace App\Service\Builder;

use App\DTO\Response\QuestionResponse;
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
                $userAnswer = UserAnswerResponseBuilder::build($answer);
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
