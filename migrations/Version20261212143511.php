<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212143511 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE met (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, type VARCHAR(255) NOT NULL, nom_photo VARCHAR(50) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE met_menu (met_id INT NOT NULL, menu_id INT NOT NULL, INDEX IDX_81F3FB0329276EF3 (met_id), INDEX IDX_81F3FB03CCD7E912 (menu_id), PRIMARY KEY (met_id, menu_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE regime_menu (regime_id INT NOT NULL, menu_id INT NOT NULL, INDEX IDX_59FBCC4E35E7D534 (regime_id), INDEX IDX_59FBCC4ECCD7E912 (menu_id), PRIMARY KEY (regime_id, menu_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE met_menu ADD CONSTRAINT FK_81F3FB0329276EF3 FOREIGN KEY (met_id) REFERENCES met (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_menu ADD CONSTRAINT FK_81F3FB03CCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE regime_menu ADD CONSTRAINT FK_59FBCC4E35E7D534 FOREIGN KEY (regime_id) REFERENCES regime (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE regime_menu ADD CONSTRAINT FK_59FBCC4ECCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_regime DROP FOREIGN KEY `FK_79C112A435E7D534`');
        $this->addSql('ALTER TABLE menu_regime DROP FOREIGN KEY `FK_79C112A4CCD7E912`');
        $this->addSql('DROP TABLE menu_regime');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE menu_regime (menu_id INT NOT NULL, regime_id INT NOT NULL, INDEX IDX_79C112A435E7D534 (regime_id), INDEX IDX_79C112A4CCD7E912 (menu_id), PRIMARY KEY (menu_id, regime_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE menu_regime ADD CONSTRAINT `FK_79C112A435E7D534` FOREIGN KEY (regime_id) REFERENCES regime (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_regime ADD CONSTRAINT `FK_79C112A4CCD7E912` FOREIGN KEY (menu_id) REFERENCES menu (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_menu DROP FOREIGN KEY FK_81F3FB0329276EF3');
        $this->addSql('ALTER TABLE met_menu DROP FOREIGN KEY FK_81F3FB03CCD7E912');
        $this->addSql('ALTER TABLE regime_menu DROP FOREIGN KEY FK_59FBCC4E35E7D534');
        $this->addSql('ALTER TABLE regime_menu DROP FOREIGN KEY FK_59FBCC4ECCD7E912');
        $this->addSql('DROP TABLE met');
        $this->addSql('DROP TABLE met_menu');
        $this->addSql('DROP TABLE regime_menu');
    }
}
