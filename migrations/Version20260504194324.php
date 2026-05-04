<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260504194324 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE clubs (id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, budget DOUBLE PRECISION NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE coaches (id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, salary DOUBLE PRECISION DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, club_id VARCHAR(36) DEFAULT NULL, PRIMARY KEY (id), CONSTRAINT FK_C413176561190A32 FOREIGN KEY (club_id) REFERENCES clubs (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_C413176561190A32 ON coaches (club_id)');
        $this->addSql('CREATE TABLE players (id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, salary DOUBLE PRECISION DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, club_id VARCHAR(36) DEFAULT NULL, PRIMARY KEY (id), CONSTRAINT FK_264E43A661190A32 FOREIGN KEY (club_id) REFERENCES clubs (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_264E43A661190A32 ON players (club_id)');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE clubs');
        $this->addSql('DROP TABLE coaches');
        $this->addSql('DROP TABLE players');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
