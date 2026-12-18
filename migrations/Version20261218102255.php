<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218102255 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE critique ADD membre_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE critique ADD CONSTRAINT FK_1F9503246A99F74A FOREIGN KEY (membre_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_1F9503246A99F74A ON critique (membre_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE critique DROP FOREIGN KEY FK_1F9503246A99F74A');
        $this->addSql('DROP INDEX IDX_1F9503246A99F74A ON critique');
        $this->addSql('ALTER TABLE critique DROP membre_id');
    }
}
