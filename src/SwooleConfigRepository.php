<?php

declare(strict_types=1);

namespace Klsoft\Yii3Swoole;

/** @api */
final readonly class SwooleConfigRepository implements SwooleConfigRepositoryInterface
{
    public function __construct(
        private bool $enableSwooleSsl,
        private array $swooleServerSettings,
    ) {}

    #[\Override]
    public function getEnableSwooleSsl(): bool
    {
        return $this->enableSwooleSsl;
    }

    #[\Override]
    public function getSwooleServerSettings(): array
    {
        return $this->swooleServerSettings;
    }
}
