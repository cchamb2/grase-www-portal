<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260615000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create subscription plan and subscription purchase tables';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('CREATE TABLE subscription_plan (
            id INT AUTO_INCREMENT NOT NULL,
            code VARCHAR(64) NOT NULL,
            name VARCHAR(255) NOT NULL,
            description LONGTEXT DEFAULT NULL,
            edition VARCHAR(32) NOT NULL,
            is_enabled TINYINT(1) NOT NULL,
            duration_days INT DEFAULT NULL,
            data_octets BIGINT DEFAULT NULL,
            time_seconds INT DEFAULT NULL,
            price_cents INT DEFAULT NULL,
            currency VARCHAR(3) DEFAULT NULL,
            sort_order INT NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            UNIQUE INDEX UNIQ_SUBSCRIPTION_PLAN_CODE (code),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE subscription_purchase (
            id INT AUTO_INCREMENT NOT NULL,
            username VARCHAR(64) NOT NULL,
            plan_code VARCHAR(64) NOT NULL,
            status VARCHAR(32) NOT NULL,
            starts_at DATETIME DEFAULT NULL,
            ends_at DATETIME DEFAULT NULL,
            data_octets_purchased BIGINT DEFAULT NULL,
            time_seconds_purchased INT DEFAULT NULL,
            price_cents INT DEFAULT NULL,
            currency VARCHAR(3) DEFAULT NULL,
            payment_reference VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            notes LONGTEXT DEFAULT NULL,
            INDEX subscription_purchase_username_idx (username),
            INDEX subscription_purchase_status_idx (status),
            INDEX subscription_purchase_starts_at_idx (starts_at),
            INDEX subscription_purchase_ends_at_idx (ends_at),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        $this->addSql('DROP TABLE subscription_purchase');
        $this->addSql('DROP TABLE subscription_plan');
    }
}
