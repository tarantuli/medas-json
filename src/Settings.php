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

readonly class Settings
{
    public function __construct(
        public bool $prettyPrint = false,
        public bool $urlSafe = false,
        public bool $normalizeObjects = true,
    )
    {
    }
}
