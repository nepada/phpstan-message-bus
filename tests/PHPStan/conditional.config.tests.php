<?php
declare(strict_types = 1);

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;

$config = ['parameters' => ['ignoreErrors' => []]];

if (InstalledVersions::satisfies(new VersionParser(), 'phpstan/phpstan', '<1.10.36')) {
    $config['parameters']['ignoreErrors'][] = [
        'message' => '~^Class PHPStan\\\\Rules\\\\Exceptions\\\\CatchWithUnthrownExceptionRule does not have a constructor and must be instantiated without any parameters\\.$~',
        'path' => '../../tests/MessageBus/CatchWithUnthrownExceptionRuleTest.php',
        'count' => 1,
    ];
}

if (InstalledVersions::satisfies(new VersionParser(), 'phpstan/phpstan', '<2.3.6')) {
    $config['parameters']['ignoreErrors'][] = [
        'message' => '~^Class PHPStan\\\\Rules\\\\Exceptions\\\\CatchWithUnthrownExceptionRule constructor invoked with 3 parameters, 2 required\\.$~',
        'identifier' => 'arguments.count',
        'path' => __DIR__ . '/../../tests/MessageBus/CatchWithUnthrownExceptionRuleTest.php',
        'count' => 1,
    ];
    $config['parameters']['ignoreErrors'][] = [
        'message' => '~^Parameter \\#2 \\$reportUncheckedExceptionDeadCatch of class PHPStan\\\\Rules\\\\Exceptions\\\\CatchWithUnthrownExceptionRule constructor expects bool, PHPStan\\\\Rules\\\\Comparison\\\\ConstantConditionInTraitHelper given\\.$~',
        'identifier' => 'argument.type',
        'path' => __DIR__ . '/../../tests/MessageBus/CatchWithUnthrownExceptionRuleTest.php',
        'count' => 1,
    ];
} else {
    $config['parameters']['ignoreErrors'][] = [
        'message' => '~^Class PHPStan\\\\Rules\\\\Exceptions\\\\CatchWithUnthrownExceptionRule constructor invoked with 2 parameters, 3 required\\.$~',
        'identifier' => 'arguments.count',
        'path' => __DIR__ . '/../../tests/MessageBus/CatchWithUnthrownExceptionRuleTest.php',
        'count' => 1,
    ];
    $config['parameters']['ignoreErrors'][] = [
        'message' => '~^Parameter \\#2 \\$constantConditionInTraitHelper of class PHPStan\\\\Rules\\\\Exceptions\\\\CatchWithUnthrownExceptionRule constructor expects PHPStan\\\\Rules\\\\Comparison\\\\ConstantConditionInTraitHelper, true given\\.$~',
        'identifier' => 'argument.type',
        'path' => __DIR__ . '/../../tests/MessageBus/CatchWithUnthrownExceptionRuleTest.php',
        'count' => 1,
    ];
}

return $config;
