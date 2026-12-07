<?php

declare(strict_types=1);

namespace Tests;

use DI\Container;
use Jax\Config;
use Jax\FileSystem;
use Jax\Mailer;
use Jax\ServiceConfig;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

use function DI\autowire;

/**
 * @internal
 */
#[CoversNothing]
abstract class TestCase extends PHPUnitTestCase
{
    protected Container $container;

    /**
     * Set up for tests, runs before each test.
     */

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = new Container();

        // Prevent test suite from mutating files
        $this->stubFileSystem();
        $this->stubMailer();

        $this->setServiceConfig();
        $this->setBoardConfig();
    }

    protected function stubFileSystem($type = 'stub'): void
    {
        $fileSystem = $type === 'mock'
            ? $this->getMockBuilder(FileSystem::class)
            : $this->getStubBuilder(FileSystem::class);
        $fileSystem->onlyMethods([
            'copy',
            'copyDirectory',
            'mkdir',
            'putContents',
            'removeDirectory',
            'rename',
            'unlink',
        ]);

        $fileSystem = $fileSystem instanceof MockBuilder ? $fileSystem->getMock() : $fileSystem->getStub();

        $this->container->set(FileSystem::class, $fileSystem);
    }

    protected function stubMailer($type = 'stub'): void
    {
        $mailer = $type === 'mock'
            ? $this->getMockBuilder(Mailer::class)
            : $this->getStubBuilder(Mailer::class);

        $mailer
            ->disableOriginalConstructor()
            ->onlyMethods([
                'mail',
                'mailTemplate'
            ]);

        $mailer = $mailer instanceof MockBuilder ? $mailer->getMock() : $mailer->getStub();

        $this->container->set(Mailer::class, $mailer);
    }

    protected function setServiceConfig($config = []): void
    {
        $this->container->set(ServiceConfig::class, autowire()->constructorParameter('config', [
            'badnamechars' => "@[^\\w' ?]@",
            'boardname' => 'Example Forums',
            'domain' => 'example.com',
            'mail_from' => 'Example Forums <no-reply@example.com>',
            'prefix' => 'jaxboards',
            'service' => false,
            'sql_driver' => 'sqliteMemory',
            'sql_db' => 'jaxboards',
            'sql_host' => '127.0.0.1',
            'sql_username' => 'root',
            'sql_password' => '',
            'sql_prefix' => 'jaxboards_',
            'timetologout' => 900,
            ...$config,
        ]));
    }

    protected function setBoardConfig($config = []): void
    {
        $this->container->set(Config::class, autowire()->constructorParameter('boardConfig', [
            'boardoffline' => 0,
            'badgesEnabled' => 1,
            'birthdays' => 1,
            'emotepack' => 'keshaemotes',
            'offlinetext' => 'The board is offline!',
            'reactions' => 1,
            'shoutbox' => 1,
            'shoutbox_num' => 10,
            'timetoidle' => 300,
            'timetologout' => 900,
            ...$config,
        ]));
    }
}
