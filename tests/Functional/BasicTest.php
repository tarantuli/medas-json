<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\JsonTest\Functional;

use Medas\Json\{JsonEncoder, Settings, StringProtector};
use Medas\JsonTest\MockUps\ByteValues;
use PHPUnit\Framework\TestCase;

class BasicTest extends TestCase
{
    public function testBasicArray(): void
    {
        $encoder = service(JsonEncoder::class);

        $data = [
            'a' => 'b',
            1 => 2,
            '€',
            "non-unicode bytes \xF0\xA4\xAD\xA2\xF0\xA4\xAD\xA2\xF0\xA4\xAD",
        ];

        self::assertEquals($data, $encoder->decode($encoder->encode($data)));
        self::assertEquals($data, $encoder->decode($encoder->encode($data, new Settings(true))));
    }

    public function testStringProtector(): void
    {
        $protector = service(StringProtector::class);

        $data = [
            'a' => 'b',
            1 => 2,
            '€',
            "non-unicode bytes \xF0\xA4\xAD\xA2\xF0\xA4\xAD\xA2\xF0\xA4\xAD",
        ];

        self::assertEquals($data, $protector->decode($protector->encode($data)));
        self::assertEquals($data, $protector->decode($protector->encode($data, true)));
    }

    public function testEnumValuesAreProtectedLikeStrings(): void
    {
        $encoder = service(JsonEncoder::class);

        foreach (ByteValues::cases() as $case) {
            self::assertSame([$case->value], $encoder->decode($encoder->encode([$case])));
        }

        self::assertSame('"plain"', $encoder->encode(ByteValues::Plain));
    }
}
