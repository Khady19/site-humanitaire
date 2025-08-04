<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250623194620 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE mission_beneficiaire DROP FOREIGN KEY FK_662A95A65AF81F68
        // SQL);
        // $this->addSql(<<<'SQL'
        //     DROP TABLE beneficiaire
        // SQL);
        // $this->addSql(<<<'SQL'
        //     DROP INDEX IDX_662A95A65AF81F68 ON mission_beneficiaire
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE mission_beneficiaire CHANGE beneficiaire_id benevole_id INT NOT NULL
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6E77B7C09 FOREIGN KEY (benevole_id) REFERENCES benevole (id)
        // SQL);
        // $this->addSql(<<<'SQL'
        //     CREATE INDEX IDX_662A95A6E77B7C09 ON mission_beneficiaire (benevole_id)
        // SQL);
        // Add etat column without default value
        $this->addSql('ALTER TABLE projet ADD etat VARCHAR(20) NOT NULL');
        // Update existing records with default value
        $this->addSql("UPDATE projet SET etat = 'en_cours'");
    }

    public function down(Schema $schema): void
    {
        // Drop etat column
        $this->addSql('ALTER TABLE projet DROP etat');
        // this down() migration is auto-generated, please modify it to your needs
        // $this->addSql(<<<'SQL'
        //     CREATE TABLE beneficiaire (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone VARCHAR(20) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, adresse VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, ville VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, pays VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, statut VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, date_inscription DATETIME NOT NULL, motivation VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, competences VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, disponibilite VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, domaine_interet VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6E77B7C09
        // SQL);
        // $this->addSql(<<<'SQL'
        //     DROP INDEX IDX_662A95A6E77B7C09 ON `mission_beneficiaire`
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE `mission_beneficiaire` CHANGE benevole_id beneficiaire_id INT NOT NULL
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE `mission_beneficiaire` ADD CONSTRAINT FK_662A95A65AF81F68 FOREIGN KEY (beneficiaire_id) REFERENCES beneficiaire (id)
        // SQL);
        // $this->addSql(<<<'SQL'
        //     CREATE INDEX IDX_662A95A65AF81F68 ON `mission_beneficiaire` (beneficiaire_id)
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE projet DROP etat
        // SQL);
    }
}
