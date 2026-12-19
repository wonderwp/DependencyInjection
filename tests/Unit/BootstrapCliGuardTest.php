<?php

declare(strict_types=1);

namespace WonderWp\Component\DependencyInjection\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * tests/bootstrap.php is reachable over HTTP when vendor/ sits under the web root (DI-004):
 * it then loads the host's Composer autoload.php outside of WordPress. A real HTTP check
 * is an Integration smoke (see the audit's "Test de preuve"), not something PHPUnit's CLI
 * runner can reproduce by invoking the file itself (PHP_SAPI is always "cli" there). This
 * test only proves the guard is present, and runs before anything else in the file.
 */
class BootstrapCliGuardTest extends TestCase
{
    public function testBootstrapExitsImmediatelyOutsideCli(): void
    {
        $source = file_get_contents(dirname(__DIR__) . '/bootstrap.php');

        $guardPosition   = strpos($source, "PHP_SAPI !== 'cli'");
        $firstRequirePos = strpos($source, 'require_once');

        $this->assertNotFalse($guardPosition, 'tests/bootstrap.php must guard on PHP_SAPI.');
        $this->assertLessThan(
            $firstRequirePos,
            $guardPosition,
            'The CLI guard must run before the autoload is required.'
        );
    }
}
