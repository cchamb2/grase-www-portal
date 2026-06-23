<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260616000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add user billing profile table for subscription checkout contact details';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        if ($schema->hasTable('user_billing_profile')) {
            $this->write('Skipping user_billing_profile creation because table already exists.');

            return;
        }

        $this->addSql('CREATE TABLE user_billing_profile (
            username VARCHAR(64) NOT NULL,
            address_line1 VARCHAR(255) DEFAULT NULL,
            address_line2 VARCHAR(255) DEFAULT NULL,
            city VARCHAR(255) DEFAULT NULL,
            state_region VARCHAR(255) DEFAULT NULL,
            postal_code VARCHAR(32) DEFAULT NULL,
            country VARCHAR(2) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY(username)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        if (!$schema->hasTable('user_billing_profile')) {
            $this->write('Skipping user_billing_profile drop because table does not exist.');

            return;
        }

        $this->addSql('DROP TABLE user_billing_profile');
    }
}
