<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214091712 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE met_allergene (met_id INT NOT NULL, allergene_id INT NOT NULL, INDEX IDX_8594254529276EF3 (met_id), INDEX IDX_859425454646AB2 (allergene_id), PRIMARY KEY (met_id, allergene_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE met_allergene ADD CONSTRAINT FK_8594254529276EF3 FOREIGN KEY (met_id) REFERENCES met (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_allergene ADD CONSTRAINT FK_859425454646AB2 FOREIGN KEY (allergene_id) REFERENCES allergene (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met CHANGE nom nom VARCHAR(100) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE met_allergene DROP FOREIGN KEY FK_8594254529276EF3');
        $this->addSql('ALTER TABLE met_allergene DROP FOREIGN KEY FK_859425454646AB2');
        $this->addSql('DROP TABLE met_allergene');
        $this->addSql('ALTER TABLE met CHANGE nom nom VARCHAR(50) NOT NULL');
    }
}
