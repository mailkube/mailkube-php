<?php

declare(strict_types=1);

namespace Mailkube\Internal;

use Mailkube\Exception\MailkubeException;

/**
 * The one rule for what a caller may put in an HTTP header, and the one error for refusing it.
 *
 * A value is sendable when it is ASCII only and holds no CR and no LF. A line break could split
 * the header, and a non-ASCII character would reach the wire as raw bytes the server never issued
 * (PSR-7 implementations accept `\x80-\xFF` in a header value, so nothing downstream rejects it).
 * Everything the SDK lifts from a caller into a header, the API key, the User-Agent suffix and the
 * idempotency key, goes through this class so the rule cannot drift between them.
 */
final class HeaderValue
{
    /**
     * Report whether a value can be sent as an HTTP header value.
     */
    public static function isSendable(string $value): bool
    {
        return preg_match('/[\r\n\x80-\xFF]/', $value) !== 1;
    }

    /**
     * Return the value unchanged, or refuse it before any request is built.
     *
     * The message names the parameter and never the value, because the value may be a credential.
     *
     * @param string $name The caller-facing name: the argument, or the environment variable it came from.
     *
     * @throws MailkubeException If the value contains CR, LF or a non-ASCII character.
     */
    public static function require(string $name, string $value): string
    {
        if (!self::isSendable($value)) {
            throw new MailkubeException(
                "{$name} contains a non-ASCII character or a line break, so it cannot be sent as a header."
            );
        }

        return $value;
    }
}
