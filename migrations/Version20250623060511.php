<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250623060511 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE beneficiaire (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, telephone VARCHAR(20) NOT NULL, adresse VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, pays VARCHAR(255) NOT NULL, statut VARCHAR(255) NOT NULL, date_inscription DATETIME NOT NULL, motivation VARCHAR(255) DEFAULT NULL, competences VARCHAR(255) DEFAULT NULL, disponibilite VARCHAR(255) DEFAULT NULL, domaine_interet VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE `mission_beneficiaire` (id INT AUTO_INCREMENT NOT NULL, beneficiaire_id INT NOT NULL, mission_id INT NOT NULL, date_assignment DATETIME NOT NULL, statut VARCHAR(255) NOT NULL, INDEX IDX_662A95A65AF81F68 (beneficiaire_id), INDEX IDX_662A95A6BE6CAE90 (mission_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` ADD CONSTRAINT FK_662A95A65AF81F68 FOREIGN KEY (beneficiaire_id) REFERENCES beneficiaire (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` ADD CONSTRAINT FK_662A95A6BE6CAE90 FOREIGN KEY (mission_id) REFERENCES mission (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A65AF81F68
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6BE6CAE90
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE beneficiaire
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE `mission_beneficiaire`
        SQL);
    }
}
