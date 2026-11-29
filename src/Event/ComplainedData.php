<?php

declare(strict_types=1);

namespace Mailkube\Event;

use Mailkube\Internal\Payload;

/**
 * The data of an `email.complained` event: a recipient reported the message as spam.
 */
final class ComplainedData extends MessageEventData
{
    public readonly ComplaintContext $complaint;

    /**
     * Read the shared message fields plus the `complaint` block.
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->complaint = ComplaintContext::fromArray(Payload::nested($data, 'complaint'));
    }
}
