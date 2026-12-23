<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\ContractState;
use App\Domain\ContractWorkflow;
use DomainException;
use PHPUnit\Framework\TestCase;

final class ContractWorkflowTest extends TestCase
{
    public function testAllowsValidB2BApprovalLifecycle(): void
    {
        $wf = new ContractWorkflow('CTR-2026-01');
        $wf->transitionTo(ContractState::REVIEW, 'legal@fuxi.dev');
        $wf->transitionTo(ContractState::APPROVED, 'cto@fuxi.dev');
        $wf->transitionTo(ContractState::SIGNED, 'client@acme.dev');

        self::assertSame(ContractState::SIGNED, $wf->state());
        self::assertCount(3, $wf->auditTrail());
    }

    public function testRejectsIllegalTransition(): void
    {
        $wf = new ContractWorkflow('CTR-2026-02');
        $this->expectException(DomainException::class);
        $wf->transitionTo(ContractState::SIGNED, 'nobody');
    }
}
