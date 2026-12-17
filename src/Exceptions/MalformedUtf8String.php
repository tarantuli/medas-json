<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\Json\Exceptions;

use Medas\Core\Exceptions\BaseException;

class MalformedUtf8String extends BaseException
{
    private const int FRAGMENT_LENGTH = 30;

    public function __construct(int $offset, string $string)
    {
        $prefixStart = max(0, $offset - self::FRAGMENT_LENGTH);
        $prefix = substr($string, $prefixStart, $offset - $prefixStart);
        $fragment = substr($string, $offset, self::FRAGMENT_LENGTH);

        parent::__construct($offset, $prefix, $fragment);
    }

    public function pattern(): string
    {
        return 'malformed utf8 string after protecting at offset %s after %s: %s';
    }
}
