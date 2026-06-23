<?php

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260617000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove obsolete subscription_plan table after switching to resource-based premium purchases.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS subscription_plan');
    }

    public function down(Schema $schema): void
    {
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
    }
}
