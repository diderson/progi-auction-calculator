<?php

namespace App\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;

trait DatabaseSchemaTrait
{
    private static bool $schemaCreated = false;

    protected function recreateSchema(EntityManagerInterface $em): void
    {
        // On crée un schema une fois par test.
        if (self::$schemaCreated) {
            $this->truncateAllTables($em);
            return;
        }

        $meta = $em->getMetadataFactory()->getAllMetadata();
        if (!$meta) {
            throw new \RuntimeException('No Doctrine metadata found. Check Doctrine mapping.');
        }

        $tool = new SchemaTool($em);
        $tool->dropSchema($meta);
        $tool->createSchema($meta);

        self::$schemaCreated = true;
    }

    private function truncateAllTables(EntityManagerInterface $em): void
    {
        $conn = $em->getConnection();
        $platform = $conn->getDatabasePlatform();

        $conn->executeStatement('SET session_replication_role = replica;');

        $schemaManager = method_exists($conn, 'createSchemaManager')
            ? $conn->createSchemaManager()
            : $conn->getSchemaManager();

        foreach ($schemaManager->listTableNames() as $table) {
            $sql = $platform->getTruncateTableSQL($table, true);
            $conn->executeStatement($sql);
        }

        $conn->executeStatement('SET session_replication_role = origin;');
    }
}
