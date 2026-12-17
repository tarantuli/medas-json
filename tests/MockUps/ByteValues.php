<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\JsonTest\MockUps;

enum ByteValues: string
{
    case InvalidUtf8 = "\xff\xfe";
    case LooksProtected = 'b64:AAAA';
    case Plain = 'plain';
}
