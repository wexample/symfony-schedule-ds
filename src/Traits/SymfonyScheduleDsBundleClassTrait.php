<?php

namespace Wexample\SymfonyScheduleDs\Traits;

use Wexample\SymfonyHelpers\Traits\BundleClassTrait;
use Wexample\SymfonyScheduleDs\WexampleSymfonyScheduleDsBundle;

trait SymfonyScheduleDsBundleClassTrait
{
    use BundleClassTrait;

    public static function getBundleClassName(): string
    {
        return WexampleSymfonyScheduleDsBundle::class;
    }
}
