<?php
declare(strict_types = 1);

namespace NepadaTests\PHPStan\MessageBus;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use PHPStan\Rules\Comparison\ConstantConditionInTraitHelper;
use PHPStan\Rules\Exceptions\CatchWithUnthrownExceptionRule;
use PHPStan\Rules\Exceptions\DefaultExceptionTypeResolver;
use PHPStan\Rules\Rule;

/**
 * @extends DynamicExtensionsRuleTestCase<CatchWithUnthrownExceptionRule>
 */
class CatchWithUnthrownExceptionRuleTest extends DynamicExtensionsRuleTestCase
{

    protected function getRule(): Rule
    {
        $exceptionTypeResolver = new DefaultExceptionTypeResolver(
            $this->createReflectionProvider(),
            [],
            [],
            [],
            [],
        );

        if (InstalledVersions::satisfies(new VersionParser(), 'phpstan/phpstan', '<2.3.6')) {
            return new CatchWithUnthrownExceptionRule($exceptionTypeResolver, true);
        }

        return new CatchWithUnthrownExceptionRule(
            $exceptionTypeResolver,
            self::getContainer()->getByType(ConstantConditionInTraitHelper::class),
            true,
        );
    }

    public function testRule(): void
    {
        $this->analyse(
            [__DIR__ . '/Fixtures/TestService.php'],
            [
                [
                    'Dead catch - NepadaTests\PHPStan\MessageBus\Fixtures\NotImplementedException is never thrown in the try block.',
                    31,
                ],
                [
                    'Dead catch - Throwable is never thrown in the try block.',
                    45,
                ],
            ],
        );
    }

}
