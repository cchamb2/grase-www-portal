<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260609000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add self registration pending table';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('CREATE TABLE self_registration (
            username VARCHAR(16) NOT NULL,
            password VARCHAR(255) NOT NULL,
            first_name VARCHAR(255) DEFAULT NULL,
            last_name VARCHAR(255) DEFAULT NULL,
            email VARCHAR(255) DEFAULT NULL,
            voucher_username VARCHAR(64) DEFAULT NULL,
            verification_code VARCHAR(6) DEFAULT NULL,
            mfa_expires_at DATETIME DEFAULT NULL,
            original_url VARCHAR(2048) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY(username),
            UNIQUE INDEX UNIQ_SELF_REG_EMAIL (email)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('DROP TABLE self_registration');
    }
}
