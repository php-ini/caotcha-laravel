<?php

namespace Caotcha\Laravel;

class Result
{
    /** @param array<string, mixed> $answer Everything siteverify sent. */
    public function __construct(
        public readonly bool $success,
        public readonly array $answer = [],
        /** False when Caotcha could not be reached and your "unreachable" setting decided. */
        public readonly bool $reachable = true,
    ) {}

    /** 0 is a person, 1 is a bot. Null when there is no score. */
    public function score(): ?float
    {
        return isset($this->answer['score']) ? (float) $this->answer['score'] : null;
    }

    /** @return string[] */
    public function errors(): array
    {
        return $this->answer['error-codes'] ?? [];
    }

    /** @return array<string, mixed>|null The AI agent that made the visit. */
    public function agent(): ?array
    {
        return $this->answer['agent'] ?? null;
    }
}
