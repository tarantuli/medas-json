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
 * Makes strings with any bytes safe to put in JSON, and restores them afterwards. A string that isn't valid UTF-8
 * becomes `b64:` with its base64 encoding, and so does one that already starts with `b64:`. All other strings stay
 * readable.
 *
 * It also does this for the keys of arrays and for the values of backed enums.
 *
 * @notFor Keeping anything secret. Anyone can decode it.
 * @see JsonEncoder
 */
#[Service]
readonly class StringProtector
{
    private const string ENCODING_PREFIX = 'b64:';
    private const int PREFIX_LENGTH = 4;

    /**
     * Returns the value with every string in it safe for JSON. Backed enums are replaced by their values.
     *
     * @param bool $urlSafe Whether encoded strings only have characters that can be in a URL
     * @throws Exceptions\ObjectFoundInValue When there's an object in it other than a backed enum.
     */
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

    /**
     * Returns the value with the original strings, also when they were encoded for a URL.
     *
     * @throws Exceptions\InvalidBase64String When a string starts with `b64:`, but isn't valid after that.
     */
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
