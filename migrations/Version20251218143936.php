<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251218143936 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE IF NOT EXISTS message (id INT AUTO_INCREMENT NOT NULL, author_id INT DEFAULT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_B6BD307FF675F31B (author_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE IF NOT EXISTS user_accepter (user_id INT NOT NULL, accepter_id INT NOT NULL, INDEX IDX_6244A71FA76ED395 (user_id), INDEX IDX_6244A71F48D7472D (accepter_id), PRIMARY KEY(user_id, accepter_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        // $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307FF675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        //$this->addSql('ALTER TABLE user_accepter ADD CONSTRAINT FK_6244A71FA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        //$this->addSql('ALTER TABLE user_accepter ADD CONSTRAINT FK_6244A71F48D7472D FOREIGN KEY (accepter_id) REFERENCES user (id)');
        // $this->addSql('DROP TABLE user_user');
        //$this->addSql('ALTER TABLE user_demande DROP FOREIGN KEY FK_F7129A803AD8644E');
        //$this->addSql('ALTER TABLE user_demande DROP FOREIGN KEY FK_F7129A80233D34C1');
        //$this->addSql('DROP INDEX IDX_F7129A803AD8644E ON user_demande');
        //$this->addSql('DROP INDEX IDX_F7129A80233D34C1 ON user_demande');
        //$this->addSql('DROP INDEX `primary` ON user_demande');
        //$this->addSql('ALTER TABLE user_demande ADD user_id INT NOT NULL, ADD demander_id INT NOT NULL, DROP user_source, DROP user_target');
        //$this->addSql('ALTER TABLE user_demande ADD CONSTRAINT FK_7E99C9AFA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        //$this->addSql('ALTER TABLE user_demande ADD CONSTRAINT FK_7E99C9AF4C21AB48 FOREIGN KEY (demander_id) REFERENCES user (id)');
        //$this->addSql('CREATE INDEX IDX_7E99C9AFA76ED395 ON user_demande (user_id)');
        //$this->addSql('CREATE INDEX IDX_7E99C9AF4C21AB48 ON user_demande (demander_id)');
        // $this->addSql('ALTER TABLE user_demande ADD PRIMARY KEY (user_id, demander_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_user (user_source INT NOT NULL, user_target INT NOT NULL, INDEX IDX_F7129A803AD8644E (user_source), INDEX IDX_F7129A80233D34C1 (user_target), PRIMARY KEY(user_source, user_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307FF675F31B');
        $this->addSql('ALTER TABLE user_accepter DROP FOREIGN KEY FK_6244A71FA76ED395');
        $this->addSql('ALTER TABLE user_accepter DROP FOREIGN KEY FK_6244A71F48D7472D');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE user_accepter');
        $this->addSql('ALTER TABLE user_demande DROP FOREIGN KEY FK_7E99C9AFA76ED395');
        $this->addSql('ALTER TABLE user_demande DROP FOREIGN KEY FK_7E99C9AF4C21AB48');
        $this->addSql('DROP INDEX IDX_7E99C9AFA76ED395 ON user_demande');
        $this->addSql('DROP INDEX IDX_7E99C9AF4C21AB48 ON user_demande');
        $this->addSql('DROP INDEX `PRIMARY` ON user_demande');
        $this->addSql('ALTER TABLE user_demande ADD user_source INT NOT NULL, ADD user_target INT NOT NULL, DROP user_id, DROP demander_id');
        $this->addSql('ALTER TABLE user_demande ADD CONSTRAINT FK_F7129A803AD8644E FOREIGN KEY (user_source) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_demande ADD CONSTRAINT FK_F7129A80233D34C1 FOREIGN KEY (user_target) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_F7129A803AD8644E ON user_demande (user_source)');
        $this->addSql('CREATE INDEX IDX_F7129A80233D34C1 ON user_demande (user_target)');
        $this->addSql('ALTER TABLE user_demande ADD PRIMARY KEY (user_source, user_target)');
    }
}
