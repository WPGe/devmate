<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115033406 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE project_task (id SERIAL NOT NULL, project_id INT NOT NULL, skill_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, position INT NOT NULL, difficulty VARCHAR(50) NOT NULL, xp_reward INT NOT NULL, is_optional BOOLEAN NOT NULL, estimated_days INT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_6BEF133D166D1F9C ON project_task (project_id)');
        $this->addSql('CREATE INDEX IDX_6BEF133D5585C142 ON project_task (skill_id)');
        $this->addSql('CREATE INDEX idx_project_position ON project_task (project_id, position)');
        $this->addSql('CREATE TABLE skill_dependency (id SERIAL NOT NULL, skill_id INT NOT NULL, prerequisite_skill_id INT NOT NULL, position INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_3AD189775585C142 ON skill_dependency (skill_id)');
        $this->addSql('CREATE INDEX IDX_3AD1897742D6CFE9 ON skill_dependency (prerequisite_skill_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_skill_dependency ON skill_dependency (skill_id, prerequisite_skill_id)');
        $this->addSql('ALTER TABLE project_task ADD CONSTRAINT FK_6BEF133D166D1F9C FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE project_task ADD CONSTRAINT FK_6BEF133D5585C142 FOREIGN KEY (skill_id) REFERENCES skills (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE skill_dependency ADD CONSTRAINT FK_3AD189775585C142 FOREIGN KEY (skill_id) REFERENCES skills (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE skill_dependency ADD CONSTRAINT FK_3AD1897742D6CFE9 FOREIGN KEY (prerequisite_skill_id) REFERENCES skills (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE project_task DROP CONSTRAINT FK_6BEF133D166D1F9C');
        $this->addSql('ALTER TABLE project_task DROP CONSTRAINT FK_6BEF133D5585C142');
        $this->addSql('ALTER TABLE skill_dependency DROP CONSTRAINT FK_3AD189775585C142');
        $this->addSql('ALTER TABLE skill_dependency DROP CONSTRAINT FK_3AD1897742D6CFE9');
        $this->addSql('DROP TABLE project_task');
        $this->addSql('DROP TABLE skill_dependency');
    }
}
