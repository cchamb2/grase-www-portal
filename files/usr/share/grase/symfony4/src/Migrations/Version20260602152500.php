<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add FreeRADIUS 3 SQL client server column to nas table
 */
final class Version20260602152500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add nullable server column to nas table for FreeRADIUS 3 SQL client compatibility';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('ALTER TABLE nas ADD COLUMN server varchar(64) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('ALTER TABLE nas DROP COLUMN server');
    }
}
