<?php
declare(strict_types=1);

namespace App\Grpc;

use App\Grpc\Training\GetQuestionRequest;
use App\Grpc\Training\GetQuestionResponse;
use App\Grpc\Training\SubmitAnswerRequest;
use App\Grpc\Training\SubmitAnswerResponse;
use Spiral\RoadRunner\GRPC\ServiceInterface;
use Spiral\RoadRunner\GRPC\ContextInterface;

interface TrainingServiceInterface extends ServiceInterface
{
    public const NAME = 'training.TrainingService';
    public function GetQuestion(ContextInterface $ctx, GetQuestionRequest $request): GetQuestionResponse;

    public function SubmitAnswer(ContextInterface $ctx, SubmitAnswerRequest $request): SubmitAnswerResponse;
}
