<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector;
use Rector\Set\ValueObject\SetList;
use RectorLaravel\Set\LaravelSetList;

// This package targets PHP 8.3+ exclusively, so version-specific PHP and
// Laravel level sets are safe — there is no older version to break support for.
return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withPhpSets(php83: true)
    ->withSets([
        SetList::CODE_QUALITY,
        SetList::DEAD_CODE,
        SetList::TYPE_DECLARATION,
        SetList::PRIVATIZATION,
        LaravelSetList::LARAVEL_CODE_QUALITY,
        LaravelSetList::LARAVEL_COLLECTION,
    ])
    // The anonymous test case is built as `new class('test_run')`, so PHPUnit needs
    // the empty test_run() that Rector 2.9 would remove.
    ->withSkip([
        RemoveEmptyClassMethodRector::class => [
            __DIR__.'/tests/Feature/InvariantAssertionCountTest.php',
        ],
    ]);
