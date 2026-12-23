<?php

declare(strict_types=1);

namespace App\Domain;

use DomainException;

enum ContractState: string
{
    case DRAFT = 'DRAFT';
    case REVIEW = 'REVIEW';
    case APPROVED = 'APPROVED';
    case SIGNED = 'SIGNED';
    case ARCHIVED = 'ARCHIVED';
}

final class ContractWorkflow
{
    private const TRANSITIONS = [
        'DRAFT' => ['REVIEW'],
        'REVIEW' => ['DRAFT', 'APPROVED'],
        'APPROVED' => ['SIGNED', 'ARCHIVED'],
        'SIGNED' => ['ARCHIVED'],
        'ARCHIVED' => [],
    ];

    /** @var list<array{from: string, to: string, actor: string}> */
    private array $auditTrail = [];

    public function __construct(
        public readonly string $contractId,
        private ContractState $state = ContractState::DRAFT,
    ) {
    }

    public function state(): ContractState
    {
        return $this->state;
    }

    public function transitionTo(ContractState $next, string $actor): void
    {
        $allowed = self::TRANSITIONS[$this->state->value] ?? [];
        if (!in_array($next->value, $allowed, true)) {
            throw new DomainException("Invalid transition from {$this->state->value} to {$next->value}.");
        }
        $this->auditTrail[] = [
            'from' => $this->state->value,
            'to' => $next->value,
            'actor' => trim($actor),
        ];
        $this->state = $next;
    }

    /** @return list<array{from: string, to: string, actor: string}> */
    public function auditTrail(): array
    {
        return $this->auditTrail;
    }
}
