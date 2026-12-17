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
 * Converts values to JSON and back. Unlike `json_encode()`, it also takes strings that aren't valid UTF-8, such as
 * binary data, and gives them back unchanged.
 *
 * It does that by writing such a string as `b64:` with its base64 encoding. A text that happens to start with `b64:` is
 * encoded too, so it isn't mistaken for one. Other programs that read the JSON have to know about this.
 *
 * Objects don't survive: `decode()` gives back arrays and strings.
 *
 * @assumes JSON from elsewhere has no strings that start with `b64:`, unless they're meant this way. `decode()` can't
 *          tell the difference.
 * @see ObjectsNormalizer
 * @see StringProtector
 */
#[Service]
readonly class JsonEncoder
{
    public function __construct(
        /** Finds what's wrong when a string still isn't valid UTF-8. */
        private InvalidUtf8OffsetFinder $invalidUtf8OffsetFinder,

        /** Converts the objects in the data. */
        private ObjectsNormalizer       $objectsNormalizer,

        /** Has the settings to use when none are given. */
        private SettingsFactory         $settingsFactory,

        /** Encodes and decodes the strings that aren't valid UTF-8. */
        private StringProtector         $stringProtector,
    )
    {
    }

    /**
     * Returns the data as JSON, with Unicode characters and slashes as they are.
     *
     * @throws Exceptions\ObjectFoundInValue When there's an object in it that can't be converted.
     * @throws \JsonException When JSON can't hold the data for another reason, such as infinity or very deep nesting.
     */
    public function encode(mixed $data, Settings|null $settings = null): string
    {
        $settings ??= $this->settingsFactory->create();

        if ($settings->normalizeObjects) {
            $data = $this->objectsNormalizer->normalize($data);
        }

        $data = $this->stringProtector->encode($data, $settings->urlSafe);
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

        if ($settings->prettyPrint) {
            $flags |= JSON_PRETTY_PRINT;
        }

        try {
            return json_encode($data, flags: $flags);
        }
        catch (\JsonException $e) {
            if ($e->getMessage() === 'Malformed UTF-8 characters, possibly incorrectly encoded') {
                $rawString = var_export($data, true);
                $offset = $this->invalidUtf8OffsetFinder->find($rawString);

                if ($offset !== null) {
                    throw new Exceptions\MalformedUtf8String($offset, $rawString);
                }
            }

            throw $e;
        }
    }

    /**
     * Returns the value that the JSON stands for. Objects become associative arrays.
     *
     * @param Settings|null $settings Not used at the moment
     * @throws Exceptions\InvalidBase64String When a string starts with `b64:`, but isn't valid after that.
     * @throws \JsonException When it isn't valid JSON.
     * @noinspection PhpUnusedParameterInspection
     */
    public function decode(string $string, Settings|null $settings = null): mixed
    {
        $data = json_decode($string, flags: JSON_OBJECT_AS_ARRAY | JSON_THROW_ON_ERROR);

        return $this->stringProtector->decode($data);
    }
}
