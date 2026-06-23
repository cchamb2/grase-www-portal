<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260610000300 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update pending self registration table for one page MFA registration';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        if (!$schema->hasTable('self_registration')) {
            $this->write('Skipping self_registration update because table does not exist.');

            return;
        }

        $table = $schema->getTable('self_registration');

        if (!$table->hasColumn('first_name')) {
            $this->addSql('ALTER TABLE self_registration ADD first_name VARCHAR(255) DEFAULT NULL');
        }

        if (!$table->hasColumn('last_name')) {
            $this->addSql('ALTER TABLE self_registration ADD last_name VARCHAR(255) DEFAULT NULL');
        }

        if (!$table->hasColumn('mfa_expires_at')) {
            $this->addSql('ALTER TABLE self_registration ADD mfa_expires_at DATETIME DEFAULT NULL');
        }

        if (!$table->hasColumn('original_url')) {
            $this->addSql('ALTER TABLE self_registration ADD original_url VARCHAR(2048) DEFAULT NULL');
        }

        if ($table->hasColumn('real_name')) {
            $this->addSql('ALTER TABLE self_registration DROP real_name');
        }

        $this->addSql('ALTER TABLE self_registration
            MODIFY username VARCHAR(16) NOT NULL,
            MODIFY email VARCHAR(255) DEFAULT NULL,
            MODIFY verification_code VARCHAR(6) DEFAULT NULL
        ');

        if (!$table->hasIndex('UNIQ_SELF_REG_EMAIL')) {
            $this->addSql('ALTER TABLE self_registration ADD UNIQUE INDEX UNIQ_SELF_REG_EMAIL (email)');
        }
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            $this->connection->getDatabasePlatform()->getName() !== 'mysql',
            'Migration can only be executed safely on mysql.'
        );

        if (!$schema->hasTable('self_registration')) {
            $this->write('Skipping self_registration rollback because table does not exist.');

            return;
        }

        $table = $schema->getTable('self_registration');

        if ($table->hasIndex('UNIQ_SELF_REG_EMAIL')) {
            $this->addSql('ALTER TABLE self_registration DROP INDEX UNIQ_SELF_REG_EMAIL');
        }

        if (!$table->hasColumn('real_name')) {
            $this->addSql('ALTER TABLE self_registration ADD real_name VARCHAR(255) NOT NULL');
        }

        if ($table->hasColumn('first_name')) {
            $this->addSql('ALTER TABLE self_registration DROP first_name');
        }

        if ($table->hasColumn('last_name')) {
            $this->addSql('ALTER TABLE self_registration DROP last_name');
        }

        if ($table->hasColumn('mfa_expires_at')) {
            $this->addSql('ALTER TABLE self_registration DROP mfa_expires_at');
        }

        if ($table->hasColumn('original_url')) {
            $this->addSql('ALTER TABLE self_registration DROP original_url');
        }

        $this->addSql('ALTER TABLE self_registration
            MODIFY username VARCHAR(64) NOT NULL,
            MODIFY verification_code VARCHAR(6) NOT NULL
        ');
    }
}
