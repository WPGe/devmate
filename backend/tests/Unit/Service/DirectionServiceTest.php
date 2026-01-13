<?php
declare(strict_types=1);

namespace App\Tests\Unit\Service;

use App\DTO\DirectionProgressData;
use App\Entity\Direction;
use App\Entity\User;
use App\Entity\UserProgress;
use App\Repository\DirectionRepository;
use App\Repository\UserProgressRepository;
use App\Service\Builder\DirectionResponseBuilder;
use App\Service\DirectionService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit тесты для DirectionService
 *
 * Мокируем ВСЕ зависимости (Repository, ResponseBuilder)
 * Тестируем ТОЛЬКО логику в методе getAllDirectionsWithUserProgress()
 */
class DirectionServiceTest extends TestCase
{
    private DirectionService $service;
    private DirectionRepository & MockObject $directionRepository;
    private UserProgressRepository & MockObject $userProgressRepository;
    private DirectionResponseBuilder & MockObject $responseBuilder;

    /**
     * setUp вызывается перед КАЖДЫМ тестом
     * Используем для инициализации моков и сервиса
     */
    protected function setUp(): void
    {
        $this->directionRepository = $this->createMock(DirectionRepository::class);
        $this->userProgressRepository = $this->createMock(UserProgressRepository::class);
        $this->responseBuilder = $this->createMock(DirectionResponseBuilder::class);

        $this->service = new DirectionService(
            $this->directionRepository,
            $this->userProgressRepository,
            $this->responseBuilder
        );
    }

    /**
     * @test
     * Сценарий: В системе 1 направление, пользователь завершил его на 100%
     *
     * Проверяем:
     * ✓ Вызвали findAll()
     * ✓ Вызвали getDirectionProgress() для каждого направления
     * ✓ Вызвали buildDirectionsList()
     * ✓ Вернули результат от buildDirectionsList()
     */
    public function testGetAllDirectionsWithUserProgressReturnsList(): void
    {
        $user = $this->createMock(User::class);
        $user->method('getId')->willReturn(1);

        $direction = $this->createMock(Direction::class);
        $direction->method('getId')->willReturn(100);
        $direction->method('getName')->willReturn('SQL');

        $this->directionRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn([$direction]);

        $this->userProgressRepository
            ->expects($this->once())
            ->method('getDirectionProgress')
            ->with($user, $direction)
            ->willReturn([]);

        $expectedDto = $this->createMock(DirectionProgressData::class);
        $this->responseBuilder
            ->expects($this->once())
            ->method('buildDirectionsList')
            ->willReturn([$expectedDto]);

        $result = $this->service->getAllDirectionsWithUserProgress($user);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertSame($expectedDto, $result[0]);
    }

    /**
     * @test
     * Сценарий: В системе 3 направления
     *
     * Проверяем что:
     * ✓ Для КАЖДОГО направления вызвали getDirectionProgress()
     * ✓ Правильно передали параметры
     */
    public function testGetAllDirectionsWithMultipleDirections(): void
    {
        $user = $this->createMock(User::class);

        $direction1 = $this->createMock(Direction::class);
        $direction1->method('getId')->willReturn(1);

        $direction2 = $this->createMock(Direction::class);
        $direction2->method('getId')->willReturn(2);

        $direction3 = $this->createMock(Direction::class);
        $direction3->method('getId')->willReturn(3);

        $this->directionRepository
            ->method('findAll')
            ->willReturn([$direction1, $direction2, $direction3]);

        $this->userProgressRepository
            ->expects($this->exactly(3))  // ← ровно 3 раза
            ->method('getDirectionProgress')
            ->willReturn([]);

        $dto1 = $this->createMock(DirectionProgressData::class);
        $dto2 = $this->createMock(DirectionProgressData::class);
        $dto3 = $this->createMock(DirectionProgressData::class);

        $this->responseBuilder
            ->expects($this->once())
            ->method('buildDirectionsList')
            ->willReturn([$dto1, $dto2, $dto3]);

        $result = $this->service->getAllDirectionsWithUserProgress($user);

        $this->assertIsArray($result);
        $this->assertCount(3, $result);
        $this->assertSame($dto1, $result[0]);
        $this->assertSame($dto2, $result[1]);
        $this->assertSame($dto3, $result[2]);
    }

    /**
     * @test
     * Сценарий: В системе нет направлений
     */
    public function testGetAllDirectionsWithEmptyDirections(): void
    {
        $user = $this->createMock(User::class);

        $this->directionRepository
            ->method('findAll')
            ->willReturn([]);

        $this->userProgressRepository
            ->expects($this->never())
            ->method('getDirectionProgress');

        $this->responseBuilder
            ->expects($this->once())
            ->method('buildDirectionsList')
            ->with([])
            ->willReturn([]);

        $result = $this->service->getAllDirectionsWithUserProgress($user);

        $this->assertEmpty($result);
    }

    /**
     * @test
     * Сценарий: Убеждаемся что calculateProgress() вызывается с данными от repository
     *
     * Это важно для бизнес-логики!
     */
    public function testGetAllDirectionsCallsCalculateProgressWithRepositoryData(): void
    {
        $user = $this->createMock(User::class);
        $direction = $this->createMock(Direction::class);

        $progress1 = $this->createMock(UserProgress::class);
        $progress1->method('getStatus')->willReturn(UserProgress::STATUS_COMPLETED);

        $progress2 = $this->createMock(UserProgress::class);
        $progress2->method('getStatus')->willReturn(UserProgress::STATUS_IN_PROGRESS);

        $userProgressList = [$progress1, $progress2];

        $this->directionRepository
            ->method('findAll')
            ->willReturn([$direction]);

        $this->userProgressRepository
            ->method('getDirectionProgress')
            ->willReturn($userProgressList);

        $capturedData = [];
        $this->responseBuilder
            ->expects($this->once())
            ->method('buildDirectionsList')
            ->willReturnCallback(function($data) use (&$capturedData) {
                $capturedData = $data;
                return [];
            });


        $this->service->getAllDirectionsWithUserProgress($user);

        $this->assertCount(1, $capturedData);

        $directionData = $capturedData[0];
        $this->assertInstanceOf(DirectionProgressData::class, $directionData);

        $this->assertEquals(50, $directionData->completionPercentage);
    }

    /**
     * @test
     * Сценарий: Repository выбросил исключение
     *
     * Проверяем что исключение пробивается наверх
     */
    public function testGetAllDirectionsThrowsExceptionWhenRepositoryFails(): void
    {
        $user = $this->createMock(User::class);

        $this->directionRepository
            ->method('findAll')
            ->willThrowException(new \Exception('Database error'));

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Database error');

        $this->service->getAllDirectionsWithUserProgress($user);
    }

    public function testGetAllDirectionsReturnsZeroProgressWhenEmpty(): void
    {
        $user = $this->createMock(User::class);
        $direction = $this->createMock(Direction::class);

        $this->directionRepository
            ->method('findAll')
            ->willReturn([$direction]);

        $this->userProgressRepository
            ->method('getDirectionProgress')
            ->willReturn([]);

        $capturedData = null;
        $this->responseBuilder
            ->expects($this->once())
            ->method('buildDirectionsList')
            ->willReturnCallback(function($data) use (&$capturedData) {
                $capturedData = $data;
                return [];
            });

        $this->service->getAllDirectionsWithUserProgress($user);

        $this->assertEquals(0, $capturedData[0]->completionPercentage);
    }

    public function testGetAllDirectionsReturnsCorrectPercentageWithPartialProgress(): void
    {
        $user = $this->createMock(User::class);
        $direction = $this->createMock(Direction::class);

        $completed = $this->createMock(UserProgress::class);
        $completed->method('getStatus')->willReturn(UserProgress::STATUS_COMPLETED);

        $inProgress = $this->createMock(UserProgress::class);
        $inProgress->method('getStatus')->willReturn(UserProgress::STATUS_IN_PROGRESS);

        $notStarted = $this->createMock(UserProgress::class);
        $notStarted->method('getStatus')->willReturn(UserProgress::STATUS_NOT_STARTED);

        $this->directionRepository
            ->method('findAll')
            ->willReturn([$direction]);

        $this->userProgressRepository
            ->method('getDirectionProgress')
            ->willReturn([$completed, $inProgress, $notStarted]);

        $capturedData = null;
        $this->responseBuilder
            ->expects($this->once())
            ->method('buildDirectionsList')
            ->willReturnCallback(function($data) use (&$capturedData) {
                $capturedData = $data;
                return [];
            });

        $this->service->getAllDirectionsWithUserProgress($user);

        $this->assertEquals(33, $capturedData[0]->completionPercentage);
    }
}
