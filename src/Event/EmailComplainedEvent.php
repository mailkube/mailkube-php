<?php

declare(strict_types=1);

namespace Mailkube\Event;

use Mailkube\Internal\Payload;

/**
 * A recipient reported the message as spam through their provider's feedback loop. The address is now suppressed.
 */
final class EmailComplainedEvent extends WebhookEvent
{
    public readonly ComplainedData $data;

    /**
     * Read the envelope plus the typed `data` block.
     *
     * @phpstan-param array<string, mixed> $body
     */
    public function __construct(array $body)
    {
        parent::__construct($body);
        $this->data = new ComplainedData(Payload::nested($body, 'data'));
    }
}
