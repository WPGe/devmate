<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class OllamaAnswerVerifier
{
    private string $ollamaUrl;
    private string $model;
    private int $timeout;

    public function __construct(
        private HttpClientInterface $client,
        string $ollamaUrl = 'http://ollama:11434',
        string $model = 'mistral',
        int $timeout = 60,
    ) {
        $this->ollamaUrl = $ollamaUrl;
        $this->model = $model;
        $this->timeout = $timeout;
    }

    /**
     * Проверить ответ пользователя с контекстом
     */
    public function verify(
        string $question,
        string $expectedAnswer,
        string $userAnswer,
        string $directionName = 'General',
        string $skillName = 'Unknown',
        string $difficulty = 'intermediate',
    ): array {
        $prompt = $this->buildPrompt(
            $question,
            $expectedAnswer,
            $userAnswer,
            $directionName,
            $skillName,
            $difficulty
        );

        try {
            $response = $this->client->request(
                'POST',
                "{$this->ollamaUrl}/api/generate",
                [
                    'json' => [
                        'model' => $this->model,
                        'prompt' => $prompt,
                        'stream' => false,
                    ],
                    'timeout' => $this->timeout,
                ]
            );

            $data = $response->toArray(false);
            $text = $data['response'] ?? '{}';

            if (preg_match('/\{.*}/s', $text, $m)) {
                $json = $m[0];
            } else {
                $json = $text;
            }

            $result = json_decode($json, true);

            if (!is_array($result) || !isset($result['score'])) {
                throw new \RuntimeException('Invalid response format: ' . $text);
            }

            $result['score'] = max(0, min(100, intval($result['score'])));
            if (!isset($result['explanation'])) {
                $result['explanation'] = '';
            }

            return $result;
        } catch (\Throwable $e) {
            error_log('Ollama error: ' . $e->getMessage());

            return [
                'score' => 0,
                'feedback' => 'Не удалось проверить ответ. Попробуйте позже.',
                'explanation' => 'Сервис проверки временно недоступен.',
            ];
        }
    }

    private function buildPrompt(
        string $question,
        string $expectedAnswer,
        string $userAnswer,
        string $directionName,
        string $skillName,
        string $difficulty,
    ): string {
        return <<<PROMPT
⚠️ ВАЖНО: Ты ДОЛЖЕН отвечать ТОЛЬКО на русском языке! Все ответы пиши на русском! ⚠️

Ты опытный преподаватель, проверяющий ответы студентов по курсу "{$directionName}".

**КОНТЕКСТ:**
- Направление: {$directionName}
- Навык: {$skillName}
- Сложность: {$difficulty}

**КРИТЕРИИ ОЦЕНКИ:**
1. Корректность: соответствие эталонному ответу по смыслу (не требуется точное совпадение слов)
2. Полнота: ответ охватывает ключевые аспекты эталона
3. Синтаксис: правильность синтаксиса и формата ответа
4. Контекст: соответствие уровню сложности навыка

**ШКАЛА ОЦЕНОК (все баллы в диапазоне 0-100):**
- 90-100: Идеальный ответ, полностью соответствует всем критериям
- 70-89: Хороший ответ, есть небольшие недочёты или упущения
- 50-69: Частично правильный ответ, значительные ошибки или пропуски
- 0-49: Неправильный или непонятный ответ, не соответствует эталону

**КРИТИЧЕСКОЕ ТРЕБОВАНИЕ:**
Верни ТОЛЬКО корректный JSON на русском языке, БЕЗ дополнительного текста перед или после JSON!
Не добавляй слова типа "Вот JSON:", "Результат:", "Evaluation:" или любой другой текст!
ТОЛЬКО JSON объект(форматированный, чтобы ответ можно было распарсить с помощью json_decode):
{ "score":<число от 0 до 100>,"feedback":"<конструктивная обратная связь на русском, 1-3 предложения>","explanation":"<объяснение правильного подхода на русском, 2-3 предложения>"}

---

**ВОПРОС СТУДЕНТА:**
{$question}

**ЭТАЛОННЫЙ (ПРАВИЛЬНЫЙ) ОТВЕТ:**
{$expectedAnswer}

**ОТВЕТ, КОТОРЫЙ ДАЛ СТУДЕНТ:**
{$userAnswer}

---

Проверь ответ студента и верни JSON.

PROMPT;
    }
}
