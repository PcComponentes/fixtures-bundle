<?php
declare(strict_types=1);

namespace PcComponentes\FixturesBundle\Tests;

use PcComponentes\FixturesBundle\Fixtures\Fixture;
use PcComponentes\FixturesBundle\Fixtures\FixturesRegistry;
use PcComponentes\FixturesBundle\FixturesBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class FixturesBundleTest extends TestCase
{
    public function testAutoconfiguredFixturesAreRegisteredAndLoadedOnce(): void
    {
        $container = new ContainerBuilder();
        $bundle = new FixturesBundle();
        $extension = $bundle->getContainerExtension();
        $extension->load([], $container);
        $bundle->build($container);

        $fixture = new class implements Fixture {
            public int $loads = 0;

            public function load(): void
            {
                ++$this->loads;
            }

            public function dependants(): array
            {
                return [];
            }
        };
        $container->register('fixture', $fixture::class)->setPublic(true)->setAutoconfigured(true);
        $container->getDefinition(FixturesRegistry::class)->setPublic(true);
        $container->compile();

        $registry = $container->get(FixturesRegistry::class);
        $registry->execute();
        $registry->execute();

        self::assertSame(1, $container->get('fixture')->loads);
    }
}
