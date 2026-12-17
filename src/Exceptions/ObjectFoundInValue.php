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

class ObjectFoundInValue extends BaseException
{
    public function __construct(object $object)
    {
        parent::__construct($object::class);
    }

    public function pattern(): string
    {
        return 'non-BackedEnum object found of class %s';
    }
}
