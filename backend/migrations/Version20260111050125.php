<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260111050125 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX uniq_1483a5e9f85e0677');
        $this->addSql('ALTER TABLE users ADD roles JSON DEFAULT \'["ROLE_USER"]\' NOT NULL');
        $this->addSql('ALTER TABLE users ADD password VARCHAR(255) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE users ADD is_active BOOLEAN DEFAULT true NOT NULL');
        $this->addSql('ALTER TABLE users RENAME COLUMN username TO name');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E95E237E06 ON users (name)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP INDEX UNIQ_1483A5E95E237E06');
        $this->addSql('ALTER TABLE users DROP roles');
        $this->addSql('ALTER TABLE users DROP password');
        $this->addSql('ALTER TABLE users DROP is_active');
        $this->addSql('ALTER TABLE users RENAME COLUMN name TO username');
        $this->addSql('CREATE UNIQUE INDEX uniq_1483a5e9f85e0677 ON users (username)');
    }
}
