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

#[Service]
readonly class StringProtector
{
    private const string ENCODING_PREFIX = 'b64:';
    private const int PREFIX_LENGTH = 4;

    /** Ensures that all byte strings in the given value are represented as valid Unicode strings */
    public function encode(mixed $value, bool $urlSafe = false): mixed
    {
        if ($value instanceof \BackedEnum) {
            $value = $value->value;
        }

        if (is_string($value)) {
            if (!mb_check_encoding($value, 'UTF-8') || str_starts_with($value, self::ENCODING_PREFIX)) {
                $encoded = self::ENCODING_PREFIX . base64_encode($value);

                return $urlSafe ? str_replace(['+', '/', '='], ['-', '_', ''], $encoded) : $encoded;
            }

            return $value;
        }

        if (is_object($value)) {
            throw new Exceptions\ObjectFoundInValue($value);
        }

        if (!is_iterable($value)) {
            return $value;
        }

        $encoded = [];

        foreach ($value as $key => $subValue) {
            $encodedKey = is_string($key) ? $this->encode($key, $urlSafe) : $key;
            $encoded[$encodedKey] = $this->encode($subValue, $urlSafe);
        }

        return $encoded;
    }

    /** Undoes the effect of encode(), restoring the original byte strings */
    public function decode(mixed $value): mixed
    {
        if (is_string($value)) {
            if (!str_starts_with($value, self::ENCODING_PREFIX)) {
                return $value;
            }

            // Undo any url-safe replacements before decoding
            $prepared = str_replace(['-', '_'], ['+', '/'], substr($value, self::PREFIX_LENGTH));
            $decoded = base64_decode($prepared, true);

            if ($decoded === false) {
                throw new Exceptions\InvalidBase64String($value);
            }

            return $decoded;
        }

        if (!is_iterable($value)) {
            return $value;
        }

        $decoded = [];

        foreach ($value as $key => $subValue) {
            $decodedKey = is_string($key) ? $this->decode($key) : $key;
            $decoded[$decodedKey] = $this->decode($subValue);
        }

        return $decoded;
    }
}
