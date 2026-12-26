<?php
/*
|--------------------------------------------------------------------------
| REUSABLE FUNCTIONS
|--------------------------------------------------------------------------
| Functions in this file can be reused by any page that includes it.
*/

/**
 * Encode a value for safe display in an HTML text or quoted-attribute context.
 *
 * This is output encoding, not input validation or SQL sanitization.
 */
function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}
