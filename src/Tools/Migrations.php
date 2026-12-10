<?php

declare(strict_types=1);

namespace Tools;

use DI\Container;
use DI\DependencyException;
use DI\NotFoundException;
use Directory;
use Jax\Database\Database;
use Jax\Database\Utils;
use Jax\DebugLog;
use Jax\Models\Service\Directory as ServiceDirectory;
use Jax\ServiceConfig;
use Override;
use PDOException;
use Tools\Migrations\Migration;

use function implode;

use const PHP_EOL;

/**
 * Updates a database from one version to another.
 *
 * Usage:
 * - migrate: Attempts to the database schema to the latest version.
 * - migrate create $modelName: Displays create table statement for model
 */
final readonly class Migrations implements CLIRoute
{
    public function __construct(
        private Console $console,
        private Container $container,
        private DebugLog $debugLog,
        private Database $database,
        private Utils $utils,
        private ServiceConfig $serviceConfig,
    ) {}

    public function getDBVersion(): int
    {
        $statsResult = $this->database->select('*', 'stats');

        /** @var array{dbVersion:?int} $statsRow */
        $statsRow = $this->database->arow($statsResult);

        return $statsRow['dbVersion'] ?? 0;
    }

    /**
     * @param array<string,string> $params
     * @throws DependencyException
     * @throws NotFoundException
     */
    #[Override]
    public function route(array $params): void
    {
        $command = $params[0] ?? '';

        match ($command) {
            'create' => $this->create($params[1] ?? ''),
            default => $this->runMigrations(),
        };
    }

    private function create(string $modelName): void
    {
        try {
            $model = $this->container->get("Jax\\Models\\{$modelName}");
            $this->console->log($this->utils->createTableQueryFromModel($model));
        } catch (NotFoundException | DependencyException) {
            $this->console->error('Cannot find model: ' . $modelName);
        }
    }

    private function runMigrations(): void
    {
        if ($this->serviceConfig->getSetting('service')) {
            $boards = ServiceDirectory::selectMany();
            foreach ($boards as $board) {
                $this->console->log('Running migration for ' . $board->boardname);
                $this->runMigration($board->boardname . '_');
            }
            return;
        }

        $this->runMigration();
    }

    private function runMigration(?string $prefix = null): void
    {
        if ($prefix !== null) {
            $this->database->setPrefix($prefix);
        }

        $migrations = $this->utils->getMigrations();

        $dbVersion = $this->getDBVersion();

        foreach ($migrations as $version => $migrationClassString) {
            if ($version <= $dbVersion) {
                continue;
            }

            $this->console->notice("migrating from v{$dbVersion} to v{$version}");

            /** @var Migration $migrationClass */
            $migrationClass = $this->container->get($migrationClassString);

            try {
                $migrationClass->execute();
            } catch (PDOException $e) {
                $this->console->error("Error updating to V{$version}: {$e->getMessage()}");
                exit(1);
            }

            // Update DB version
            $this->database->update('stats', ['dbVersion' => $version]);
        }

        $this->console->log(implode(PHP_EOL, $this->debugLog->getLog()));

        $this->console->success('You are currently up to date! DB Version: ' . $this->getDBVersion());

        $this->debugLog->clear();
    }
}
