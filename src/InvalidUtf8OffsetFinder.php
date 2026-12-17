<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\Json;

use Medas\Core\Attributes\Service;

/**
 * Finds the first byte in a string that can't be part of UTF-8, so an error message can point to it.
 *
 * @notFor Deciding whether a string is valid UTF-8. It only checks the structure, and misses some sequences that aren't
 *         allowed; use `mb_check_encoding()` for that.
 */
#[Service]
readonly class InvalidUtf8OffsetFinder
{
    /**
     * Returns the position in bytes, or `null` when it finds nothing wrong.
     */
    public function find(string $string): int|null
    {
        $length = strlen($string);
        $i = 0;

        while ($i < $length) {
            $byte = ord($string[$i]);

            // Determine how many continuation bytes this leading byte expects
            $extraBytes = match (true) {
                $byte < 0x80 => 0,
                ($byte & 0xE0) === 0xC0 => 1,
                ($byte & 0xF0) === 0xE0 => 2,
                ($byte & 0xF8) === 0xF0 => 3,
                default => -1,
            };

            if ($extraBytes === -1) {
                return $i;
            }

            for ($j = 1; $j <= $extraBytes; $j++) {
                if ($i + $j >= $length || (ord($string[$i + $j]) & 0xC0) !== 0x80) {
                    return $i;
                }
            }

            $i += $extraBytes + 1;
        }

        return null;
    }
}
