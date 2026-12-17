<?php

declare(strict_types=1);

use Medas\Json\JsonPackage;
use Medas\ObjectInstantiator\ObjectInstantiator;
use Medas\ObjectInstantiator\ObjectInstantiatorPackage;
use Medas\ServiceManager\{ServiceConfigBuilder, ServiceManager};

chdir(__DIR__);

new ServiceManager(function (): ServiceConfigBuilder {
    $config = new ServiceConfigBuilder(ObjectInstantiator::class);

    $config->addPackages([
        JsonPackage::instance(),
        ObjectInstantiatorPackage::instance(),
    ]);

    return $config;
});
