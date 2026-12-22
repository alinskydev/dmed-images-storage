<?php

namespace App\Testing\Domain;

use App\Exceptions\BusinessException;
use App\Testing\CreatesApplicationTrait;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class DomainTestCase extends BaseTestCase
{
    use CreatesApplicationTrait;
    use DatabaseTransactions;

    public array $connectionsToTransact = [
        'main',
    ];

    public int $userId;

    protected function setUp(): void
    {
        parent::setUp();

        if (isset($this->userId)) {
            setUser($this->userId);
        }
    }

    /**
     * @return array<string, mixed>
     */
    abstract protected function getValues(): array;

    /**
     * @param array<string, array{mixed, mixed}> $expected
     */
    protected function assertChanges(callable $callback, array $expected = [], ?string $error = null): void
    {
        $before = $this->getValues();
        $exception = $this->process($callback);

        if ($exception && ($error === null || !$exception instanceof BusinessException)) {
            throw $exception;
        }

        $this->assertSame($error, $exception?->error, 'Error');

        $after = $this->getValues();
        $changes = [];

        foreach ($after + $before as $key => $value) {
            $valueBefore = $before[$key] ?? null;
            $valueAfter = $after[$key] ?? null;

            if ($valueBefore !== $valueAfter) {
                $changes[$key] = [$valueBefore, $valueAfter];
            }
        }

        $expectedChanges = $this->formatChanges($expected);
        $actualChanges = $this->formatChanges($changes);
        $mismatches = [];

        foreach ($expectedChanges + $actualChanges as $key => $change) {
            $expectedChange = $expectedChanges[$key] ?? 'not changed';
            $actualChange = $actualChanges[$key] ?? 'not changed';

            if ($expectedChange !== $actualChange) {
                $mismatches[] = "$key: expected $expectedChange, actual $actualChange";
            }
        }

        $this->assertEmpty($mismatches, implode("\n", $mismatches));
    }

    private function process(callable $callback): ?\Throwable
    {
        foreach ($this->connectionsToTransact as $name) {
            DB::connection($name)->beginTransaction();
        }

        try {
            $callback();
        } catch (\Throwable $e) {
            foreach ($this->connectionsToTransact as $name) {
                DB::connection($name)->rollBack();
            }

            return $e;
        }

        foreach ($this->connectionsToTransact as $name) {
            DB::connection($name)->commit();
        }

        return null;
    }

    private function formatChanges(array $changes): array
    {
        $formattedChanges = [];
        ksort($changes);

        foreach ($changes as $key => [$before, $after]) {
            $formattedChanges[$key] = "{$this->formatValue($before)} -> {$this->formatValue($after)}";
        }

        return $formattedChanges;
    }

    private function formatValue(mixed $value): string
    {
        return match (true) {
            is_int($value), is_float($value) => (string)$value,
            $value instanceof \UnitEnum => $value->name,
            default => var_export($value, true),
        };
    }
}
