<?php

declare(strict_types=1);

/**
 * Copyright (c) 2017-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/classy
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // PhpToken is used from PHP 8.0 on only, where it is provided by PHP itself.
    ->ignoreErrorsOnPackage(
        'symfony/polyfill-php80',
        [
            ComposerDependencyAnalyser\Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    )
    // The fixtures use enums, which are available from PHP 8.1 on only.
    ->ignoreUnknownClasses([
        'Ergebnis\Classy\Test\Fixture\Classy\Php81\WithinMultipleNamespaces\Bar\Qux',
        'Ergebnis\Classy\Test\Fixture\Classy\Php81\WithinMultipleNamespaces\Foo\Qux',
        'Ergebnis\Classy\Test\Fixture\Classy\Php81\WithinNamespace\Qux',
        'Ergebnis\Classy\Test\Fixture\Classy\Php81\WithinNamespaceWithBraces\Qux',
    ])
    // The constants are not available in all supported versions of PHP.
    ->ignoreUnknownClasses([
        'T_ENUM',
        'T_NAME_QUALIFIED',
    ]);
