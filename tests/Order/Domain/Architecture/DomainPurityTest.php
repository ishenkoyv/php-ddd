<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Architecture;

use PHPUnit\Framework\TestCase;

final class DomainPurityTest extends TestCase
{
    /** @return list<string> */
    private function domainFiles(): array
    {
        $projectRoot = dirname(__DIR__, 4);
        $roots = [
            $projectRoot.'/src/Common/Domain',
            $projectRoot.'/src/Order/Domain',
        ];

        $files = [];

        foreach ($roots as $root) {
            self::assertDirectoryExists($root);

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            );

            /** @var \SplFileInfo $file */
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $files[] = $file->getPathname();
                }
            }
        }

        sort($files);

        return $files;
    }

    public function test_domain_does_not_depend_on_infrastructure_or_frameworks(): void
    {
        $forbidden = [
            'Doctrine',
            'PDO',
            'Psr\\',
            'Symfony\\',
            'Ramsey\\',
            'Infrastructure\\',
            'Application\\',
        ];

        foreach ($this->domainFiles() as $file) {
            $contents = file_get_contents($file);
            self::assertNotFalse($contents);

            foreach ($forbidden as $needle) {
                self::assertStringNotContainsString(
                    $needle,
                    $contents,
                    sprintf('Domain file "%s" depends on "%s".', $file, $needle),
                );
            }
        }
    }

    public function test_every_domain_file_declares_strict_types(): void
    {
        foreach ($this->domainFiles() as $file) {
            $contents = file_get_contents($file);
            self::assertNotFalse($contents);
            self::assertStringContainsString(
                'declare(strict_types=1);',
                $contents,
                sprintf('Domain file "%s" does not declare strict types.', $file),
            );
        }
    }

    public function test_common_domain_does_not_depend_on_the_order_context(): void
    {
        $root = dirname(__DIR__, 4).'/src/Common/Domain';
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
        );

        /** @var \SplFileInfo $file */
        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $contents = file_get_contents($file->getPathname());
            self::assertNotFalse($contents);
            self::assertStringNotContainsString(
                'App\\Order\\',
                $contents,
                sprintf('Common domain file "%s" depends on the Order context.', $file->getPathname()),
            );
        }
    }
}
