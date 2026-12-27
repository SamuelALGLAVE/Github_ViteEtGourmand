<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214091505 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE allergene (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE menu (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(50) NOT NULL, nombre_personne_minimum INT NOT NULL, prix_par_personne NUMERIC(5, 2) NOT NULL, description LONGTEXT DEFAULT NULL, quantite_restante INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE menu_theme (menu_id INT NOT NULL, theme_id INT NOT NULL, INDEX IDX_6D9C46FCCD7E912 (menu_id), INDEX IDX_6D9C46F59027487 (theme_id), PRIMARY KEY (menu_id, theme_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE met (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, type VARCHAR(255) NOT NULL, nom_photo VARCHAR(50) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE met_menu (met_id INT NOT NULL, menu_id INT NOT NULL, INDEX IDX_81F3FB0329276EF3 (met_id), INDEX IDX_81F3FB03CCD7E912 (menu_id), PRIMARY KEY (met_id, menu_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE met_allergene (met_id INT NOT NULL, allergene_id INT NOT NULL, INDEX IDX_8594254529276EF3 (met_id), INDEX IDX_859425454646AB2 (allergene_id), PRIMARY KEY (met_id, allergene_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE regime (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE regime_menu (regime_id INT NOT NULL, menu_id INT NOT NULL, INDEX IDX_59FBCC4E35E7D534 (regime_id), INDEX IDX_59FBCC4ECCD7E912 (menu_id), PRIMARY KEY (regime_id, menu_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE theme (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE menu_theme ADD CONSTRAINT FK_6D9C46FCCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_theme ADD CONSTRAINT FK_6D9C46F59027487 FOREIGN KEY (theme_id) REFERENCES theme (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_menu ADD CONSTRAINT FK_81F3FB0329276EF3 FOREIGN KEY (met_id) REFERENCES met (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_menu ADD CONSTRAINT FK_81F3FB03CCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_allergene ADD CONSTRAINT FK_8594254529276EF3 FOREIGN KEY (met_id) REFERENCES met (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE met_allergene ADD CONSTRAINT FK_859425454646AB2 FOREIGN KEY (allergene_id) REFERENCES allergene (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE regime_menu ADD CONSTRAINT FK_59FBCC4E35E7D534 FOREIGN KEY (regime_id) REFERENCES regime (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE regime_menu ADD CONSTRAINT FK_59FBCC4ECCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu_theme DROP FOREIGN KEY FK_6D9C46FCCD7E912');
        $this->addSql('ALTER TABLE menu_theme DROP FOREIGN KEY FK_6D9C46F59027487');
        $this->addSql('ALTER TABLE met_menu DROP FOREIGN KEY FK_81F3FB0329276EF3');
        $this->addSql('ALTER TABLE met_menu DROP FOREIGN KEY FK_81F3FB03CCD7E912');
        $this->addSql('ALTER TABLE met_allergene DROP FOREIGN KEY FK_8594254529276EF3');
        $this->addSql('ALTER TABLE met_allergene DROP FOREIGN KEY FK_859425454646AB2');
        $this->addSql('ALTER TABLE regime_menu DROP FOREIGN KEY FK_59FBCC4E35E7D534');
        $this->addSql('ALTER TABLE regime_menu DROP FOREIGN KEY FK_59FBCC4ECCD7E912');
        $this->addSql('DROP TABLE allergene');
        $this->addSql('DROP TABLE menu');
        $this->addSql('DROP TABLE menu_theme');
        $this->addSql('DROP TABLE met');
        $this->addSql('DROP TABLE met_menu');
        $this->addSql('DROP TABLE met_allergene');
        $this->addSql('DROP TABLE regime');
        $this->addSql('DROP TABLE regime_menu');
        $this->addSql('DROP TABLE theme');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
