<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\ValueObject\Order;

use App\Order\Domain\ValueObject\Order\OrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OrderStatusTest extends TestCase
{
    /** @return iterable<string, array{OrderStatus, OrderStatus}> */
    public static function validTransitions(): iterable
    {
        yield 'draft to submitted' => [OrderStatus::Draft, OrderStatus::Submitted];
        yield 'draft to canceled' => [OrderStatus::Draft, OrderStatus::Canceled];
        yield 'submitted to paid' => [OrderStatus::Submitted, OrderStatus::Paid];
        yield 'submitted to canceled' => [OrderStatus::Submitted, OrderStatus::Canceled];
        yield 'paid to completed' => [OrderStatus::Paid, OrderStatus::Completed];
        yield 'paid to canceled' => [OrderStatus::Paid, OrderStatus::Canceled];
    }

    /** @return iterable<string, array{OrderStatus, OrderStatus}> */
    public static function invalidTransitions(): iterable
    {
        yield 'draft to paid' => [OrderStatus::Draft, OrderStatus::Paid];
        yield 'draft to completed' => [OrderStatus::Draft, OrderStatus::Completed];
        yield 'submitted to draft' => [OrderStatus::Submitted, OrderStatus::Draft];
        yield 'submitted to completed' => [OrderStatus::Submitted, OrderStatus::Completed];
        yield 'completed to canceled' => [OrderStatus::Completed, OrderStatus::Canceled];
        yield 'canceled to submitted' => [OrderStatus::Canceled, OrderStatus::Submitted];
    }

    #[DataProvider('validTransitions')]
    public function test_allows_valid_transitions(OrderStatus $from, OrderStatus $to): void
    {
        self::assertTrue($from->canTransitionTo($to));
    }

    #[DataProvider('invalidTransitions')]
    public function test_rejects_invalid_transitions(OrderStatus $from, OrderStatus $to): void
    {
        self::assertFalse($from->canTransitionTo($to));
    }

    /** @return iterable<string, array{OrderStatus, bool, bool, bool, bool}> */
    public static function lifecycleProjections(): iterable
    {
        yield 'draft' => [OrderStatus::Draft, false, false, false, false];
        yield 'submitted' => [OrderStatus::Submitted, true, false, false, false];
        yield 'paid' => [OrderStatus::Paid, true, true, false, false];
        yield 'completed' => [OrderStatus::Completed, true, false, true, false];
        yield 'canceled' => [OrderStatus::Canceled, false, false, false, true];
    }

    #[DataProvider('lifecycleProjections')]
    public function test_lifecycle_projections(
        OrderStatus $status,
        bool $submitted,
        bool $paid,
        bool $completed,
        bool $canceled,
    ): void {
        self::assertSame($submitted, $status->isSubmitted());
        self::assertSame($paid, $status->isPaid());
        self::assertSame($completed, $status->isCompleted());
        self::assertSame($canceled, $status->isCanceled());
    }

    public function test_exact_state_checks(): void
    {
        self::assertTrue(OrderStatus::Submitted->isAwaitingPayment());
        self::assertFalse(OrderStatus::Paid->isAwaitingPayment());
        self::assertTrue(OrderStatus::Paid->isPaid());
        self::assertFalse(OrderStatus::Completed->isPaid());
        self::assertTrue(OrderStatus::Paid->isOneOf(OrderStatus::Draft, OrderStatus::Paid));
        self::assertFalse(OrderStatus::Completed->isOneOf(OrderStatus::Draft, OrderStatus::Paid));
    }

    public function test_terminal_statuses(): void
    {
        self::assertFalse(OrderStatus::Draft->isTerminal());
        self::assertFalse(OrderStatus::Submitted->isTerminal());
        self::assertFalse(OrderStatus::Paid->isTerminal());
        self::assertTrue(OrderStatus::Completed->isTerminal());
        self::assertTrue(OrderStatus::Canceled->isTerminal());
    }

    public function test_equality(): void
    {
        self::assertTrue(OrderStatus::Draft->equals(OrderStatus::Draft));
        self::assertFalse(OrderStatus::Draft->equals(OrderStatus::Submitted));
    }
}
