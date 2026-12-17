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

/**
 * How `JsonEncoder` writes its JSON.
 *
 * @see JsonEncoder
 */
readonly class Settings
{
    public function __construct(
        /** Whether to add line breaks and indentation, for people to read. */
        public bool $prettyPrint = false,

        /**
         * Whether encoded strings only have characters that can be in a URL. It does nothing to the rest of the JSON.
         */
        public bool $urlSafe = false,

        /** Whether objects are converted. Without this, any object except a backed enum is refused. */
        public bool $normalizeObjects = true,
    )
    {
    }
}
