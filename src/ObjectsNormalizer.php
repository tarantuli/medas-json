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

use Medas\Core\{
    AttributeChecker,
    Attributes\DataHolder,
    Attributes\PreferredDefault,
    Attributes\Service,
    Interfaces\HasId,
    Interfaces\Serializer,
    Interfaces\Uuid,
    Serializers\PhpSerializer
};

/**
 * Replaces the objects in a value by something JSON can hold:
 *
 * - an object with an id (`HasId`) by that id, as a string, so not by its contents
 * - a UUID by its text
 * - a date by its text in the ATOM format, such as `2026-12-17T11:00:00+01:00`, so without fractions of a second
 * - an object with the `DataHolder` attribute by an array of its properties
 * - anything iterable by an array
 *
 * Backed enums are left as they are, since `StringProtector` replaces those.
 *
 * @notFor Getting the objects back; that isn't possible from the result.
 */
#[Service]
readonly class ObjectsNormalizer
{
    private Serializer $serializer;

    public function __construct(
        /** Finds out whether an object has the `DataHolder` attribute. */
        private AttributeChecker $attributeChecker,

        /** Converts a `DataHolder` to an array. Without a serializer, `PhpSerializer` does that. */
        #[PreferredDefault('Medas\ObjectToArraySerializer\ObjectToArraySerializer')]
        Serializer|null          $serializer,
    )
    {
        $this->serializer = $serializer === null ? new PhpSerializer() : $serializer;
    }

    /**
     * Returns the value without objects, also looking inside arrays.
     *
     * @throws Exceptions\ObjectFoundInValue When there's an object of any other kind.
     */
    public function normalize(mixed $value): mixed
    {
        if (is_object($value)) {
            if ($value instanceof HasId) {
                return (string) $value->id();
            }

            if ($value instanceof Uuid) {
                return (string) $value;
            }

            if ($value instanceof \DateTimeInterface) {
                return $value->format(DATE_ATOM);
            }

            if ($this->attributeChecker->hasAttribute($value, DataHolder::class)) {
                return $this->normalize($this->serializer->serialize($value));
            }

            if (!$value instanceof \BackedEnum && !is_iterable($value)) {
                throw new Exceptions\ObjectFoundInValue($value);
            }
        }

        if (!is_iterable($value)) {
            return $value;
        }

        $normalizedValues = [];

        foreach ($value as $key => $subValue) {
            $normalizedValues[$key] = $this->normalize($subValue);
        }

        return $normalizedValues;
    }
}
