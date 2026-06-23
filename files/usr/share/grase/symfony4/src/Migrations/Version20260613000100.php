<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260613000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add password reset pending table';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('CREATE TABLE password_reset (
            username VARCHAR(16) NOT NULL,
            email VARCHAR(255) NOT NULL,
            verification_code VARCHAR(6) DEFAULT NULL,
            mfa_expires_at DATETIME DEFAULT NULL,
            verified_at DATETIME DEFAULT NULL,
            original_url VARCHAR(2048) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY(username)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('DROP TABLE password_reset');
    }
}
