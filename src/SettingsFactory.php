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
readonly class SettingsFactory
{
    public function create(): Settings
    {
        return new Settings(
            prettyPrint: false,
            urlSafe: false,
            normalizeObjects: true,
        );
    }
}
