<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251229112748 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE directions (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_495867EC5E237E06 ON directions (name)');
        $this->addSql('CREATE TABLE projects (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, difficulty_level VARCHAR(50) NOT NULL, position INT NOT NULL, total_xp INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE project_skills (project_id INT NOT NULL, skill_id INT NOT NULL, PRIMARY KEY(project_id, skill_id))');
        $this->addSql('CREATE INDEX IDX_C295FD3A166D1F9C ON project_skills (project_id)');
        $this->addSql('CREATE INDEX IDX_C295FD3A5585C142 ON project_skills (skill_id)');
        $this->addSql('CREATE TABLE questions (id SERIAL NOT NULL, skill_id INT NOT NULL, type VARCHAR(50) NOT NULL, question TEXT NOT NULL, options JSON DEFAULT NULL, correct_answer TEXT NOT NULL, position INT NOT NULL, xp_reward INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8ADC54D55585C142 ON questions (skill_id)');
        $this->addSql('CREATE TABLE skills (id SERIAL NOT NULL, direction_id INT NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, position INT NOT NULL, level INT NOT NULL, is_published BOOLEAN NOT NULL, xp_reward INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_D5311670AF73D997 ON skills (direction_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_direction_skill_name ON skills (direction_id, name)');
        $this->addSql('CREATE TABLE user_answers (id SERIAL NOT NULL, user_id INT NOT NULL, question_id INT NOT NULL, user_answer TEXT NOT NULL, ai_score INT DEFAULT NULL, ai_feedback TEXT DEFAULT NULL, ai_explanation TEXT DEFAULT NULL, is_correct BOOLEAN NOT NULL, answered_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8DDD80CA76ED395 ON user_answers (user_id)');
        $this->addSql('CREATE INDEX IDX_8DDD80C1E27F6BF ON user_answers (question_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_user_question ON user_answers (user_id, question_id)');
        $this->addSql('CREATE TABLE user_portfolio (id SERIAL NOT NULL, user_id INT NOT NULL, project_id INT NOT NULL, status VARCHAR(50) NOT NULL, completed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, code_submitted TEXT DEFAULT NULL, verified BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_A90D9D86A76ED395 ON user_portfolio (user_id)');
        $this->addSql('CREATE INDEX IDX_A90D9D86166D1F9C ON user_portfolio (project_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_user_project ON user_portfolio (user_id, project_id)');
        $this->addSql('CREATE TABLE user_progress (id SERIAL NOT NULL, user_id INT NOT NULL, skill_id INT NOT NULL, status VARCHAR(50) NOT NULL, xp_earned INT NOT NULL, completed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_C28C1646A76ED395 ON user_progress (user_id)');
        $this->addSql('CREATE INDEX IDX_C28C16465585C142 ON user_progress (skill_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_user_skill ON user_progress (user_id, skill_id)');
        $this->addSql('CREATE TABLE users (id SERIAL NOT NULL, username VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, total_xp INT NOT NULL, current_level INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9F85E0677 ON users (username)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');
        $this->addSql('ALTER TABLE project_skills ADD CONSTRAINT FK_C295FD3A166D1F9C FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE project_skills ADD CONSTRAINT FK_C295FD3A5585C142 FOREIGN KEY (skill_id) REFERENCES skills (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE questions ADD CONSTRAINT FK_8ADC54D55585C142 FOREIGN KEY (skill_id) REFERENCES skills (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE skills ADD CONSTRAINT FK_D5311670AF73D997 FOREIGN KEY (direction_id) REFERENCES directions (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_answers ADD CONSTRAINT FK_8DDD80CA76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_answers ADD CONSTRAINT FK_8DDD80C1E27F6BF FOREIGN KEY (question_id) REFERENCES questions (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_portfolio ADD CONSTRAINT FK_A90D9D86A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_portfolio ADD CONSTRAINT FK_A90D9D86166D1F9C FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_progress ADD CONSTRAINT FK_C28C1646A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_progress ADD CONSTRAINT FK_C28C16465585C142 FOREIGN KEY (skill_id) REFERENCES skills (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE project_skills DROP CONSTRAINT FK_C295FD3A166D1F9C');
        $this->addSql('ALTER TABLE project_skills DROP CONSTRAINT FK_C295FD3A5585C142');
        $this->addSql('ALTER TABLE questions DROP CONSTRAINT FK_8ADC54D55585C142');
        $this->addSql('ALTER TABLE skills DROP CONSTRAINT FK_D5311670AF73D997');
        $this->addSql('ALTER TABLE user_answers DROP CONSTRAINT FK_8DDD80CA76ED395');
        $this->addSql('ALTER TABLE user_answers DROP CONSTRAINT FK_8DDD80C1E27F6BF');
        $this->addSql('ALTER TABLE user_portfolio DROP CONSTRAINT FK_A90D9D86A76ED395');
        $this->addSql('ALTER TABLE user_portfolio DROP CONSTRAINT FK_A90D9D86166D1F9C');
        $this->addSql('ALTER TABLE user_progress DROP CONSTRAINT FK_C28C1646A76ED395');
        $this->addSql('ALTER TABLE user_progress DROP CONSTRAINT FK_C28C16465585C142');
        $this->addSql('DROP TABLE directions');
        $this->addSql('DROP TABLE projects');
        $this->addSql('DROP TABLE project_skills');
        $this->addSql('DROP TABLE questions');
        $this->addSql('DROP TABLE skills');
        $this->addSql('DROP TABLE user_answers');
        $this->addSql('DROP TABLE user_portfolio');
        $this->addSql('DROP TABLE user_progress');
        $this->addSql('DROP TABLE users');
    }
}
