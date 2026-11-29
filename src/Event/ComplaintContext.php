<?php

declare(strict_types=1);

namespace Mailkube\Event;

use Mailkube\Internal\Payload;

/**
 * A spam complaint, carried by `email.complained`.
 *
 * `recipient` is the lowercased address that complained, now suppressed. `timestamp` is when the
 * provider's report arrived. `feedbackType` is `abuse` today and `provider` is the domain of the
 * feedback loop. Both stay plain strings so a new value cannot break parsing.
 */
final class ComplaintContext
{
    /**
     * Describe one complaint.
     */
    public function __construct(
        public readonly string $recipient,
        public readonly string $timestamp,
        public readonly string $feedbackType,
        public readonly string $provider,
    ) {
    }

    /**
     * Build the block from a decoded event payload.
     *
     * @phpstan-param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            recipient: Payload::text($data, 'recipient') ?? '',
            timestamp: Payload::text($data, 'timestamp') ?? '',
            feedbackType: Payload::text($data, 'feedback_type') ?? '',
            provider: Payload::text($data, 'provider') ?? '',
        );
    }
}
