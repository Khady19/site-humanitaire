<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250628180910 extends AbstractMigration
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
       //     CREATE TABLE budget (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, montant NUMERIC(10, 2) NOT NULL, description VARCHAR(255) NOT NULL, date DATETIME NOT NULL, type VARCHAR(50) NOT NULL, INDEX IDX_73F2F77BC18272 (projet_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
       // SQL);
       // $this->addSql(<<<'SQL'
       //     CREATE TABLE rapport (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, date DATETIME NOT NULL, contenu LONGTEXT NOT NULL, pourcentage_avancement INT NOT NULL, photo VARCHAR(255) DEFAULT NULL, INDEX IDX_BE34A09CC18272 (projet_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
       // SQL);
        // $this->addSql(<<<'SQL'
        //     CREATE TABLE seuil_alerte (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(50) NOT NULL, valeur DOUBLE PRECISION NOT NULL, description VARCHAR(255) NOT NULL, actif TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        // SQL);
        // $this->addSql(<<<'SQL'
        //     CREATE TABLE tableau_de_bord (id INT AUTO_INCREMENT NOT NULL, date DATETIME NOT NULL, nombre_projets INT NOT NULL, nombre_campagnes INT NOT NULL, nombre_benevoles INT NOT NULL, montant_total_dons DOUBLE PRECISION NOT NULL, nombre_missions INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE budget ADD CONSTRAINT FK_73F2F77BC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE rapport ADD CONSTRAINT FK_BE34A09CC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
        // SQL);
        // $this->addSql(<<<'SQL'
        //     DROP TABLE beneficiaire
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE campagne DROP FOREIGN KEY FK_539B5D163256915B
        // SQL);
        // $this->addSql(<<<'SQL'
        //     DROP INDEX IDX_539B5D163256915B ON campagne
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE campagne ADD projet_id INT NOT NULL, DROP relation_id
        // SQL);
        // $this->addSql(<<<'SQL'
        //     ALTER TABLE campagne ADD CONSTRAINT FK_539B5D16C18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
        // SQL);
        // $this->addSql(<<<'SQL'
        //     CREATE INDEX IDX_539B5D16C18272 ON campagne (projet_id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //            ALTER TABLE don CHANGE projet_id projet_id INT NOT NULL
        // SQL);
        // $this->addSql(<<<'SQL'
         //   ALTER TABLE evenement DROP FOREIGN KEY FK_B2681E3256915B
       // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_B26681E3256915B ON evenement
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE evenement ADD projet_id INT NOT NULL, DROP relation_id
        // SQL);
        //$this->addSql(<<<'SQL'
           //    ALTER TABLE evenement ADD CONSTRAINT FK_B26681EC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
       // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_B26681EC18272 ON evenement (projet_id)
        // SQL);
       // $this->addSql(<<<'SQL'
        //    ALTER TABLE mission DROP FOREIGN KEY FK_9067F23C3256915B
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_9067F23C3256915B ON mission
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission ADD projet_id INT NOT NULL, DROP relation_id
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission ADD CONSTRAINT FK_9067F23CC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_9067F23CC18272 ON mission (projet_id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_662A95A65AF81F68 ON mission_beneficiaire
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission_beneficiaire CHANGE beneficiaire_id benevole_id INT NOT NULL
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6E77B7C09 FOREIGN KEY (benevole_id) REFERENCES benevole (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_662A95A6E77B7C09 ON mission_beneficiaire (benevole_id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE projet DROP FOREIGN KEY FK_50159CA93256915B
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_50159CA93256915B ON projet
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE projet CHANGE relation_id categorie_id INT DEFAULT NULL
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE projet ADD CONSTRAINT FK_50159CA9BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie_projet (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_50159CA9BCF5E72D ON projet (categorie_id)
        // SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        // $this->addSql(<<<'SQL'
        //     CREATE TABLE beneficiaire (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone VARCHAR(20) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, adresse VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, ville VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, pays VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, statut VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, date_inscription DATETIME NOT NULL, motivation VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, competences VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, disponibilite VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, domaine_interet VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE budget DROP FOREIGN KEY FK_73F2F77BC18272
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE rapport DROP FOREIGN KEY FK_BE34A09CC18272
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP TABLE budget
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP TABLE rapport
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP TABLE seuil_alerte
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP TABLE tableau_de_bord
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE campagne DROP FOREIGN KEY FK_539B5D16C18272
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_539B5D16C18272 ON campagne
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE campagne ADD relation_id INT DEFAULT NULL, DROP projet_id
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE campagne ADD CONSTRAINT FK_539B5D163256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_539B5D163256915B ON campagne (relation_id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE don CHANGE projet_id projet_id INT DEFAULT NULL
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE evenement DROP FOREIGN KEY FK_B26681EC18272
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_B26681EC18272 ON evenement
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE evenement ADD relation_id INT DEFAULT NULL, DROP projet_id
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE evenement ADD CONSTRAINT FK_B26681E3256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_B26681E3256915B ON evenement (relation_id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission DROP FOREIGN KEY FK_9067F23CC18272
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_9067F23CC18272 ON mission
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission ADD relation_id INT DEFAULT NULL, DROP projet_id
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE mission ADD CONSTRAINT FK_9067F23C3256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_9067F23C3256915B ON mission (relation_id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6E77B7C09
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_662A95A6E77B7C09 ON `mission_beneficiaire`
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE `mission_beneficiaire` CHANGE benevole_id beneficiaire_id INT NOT NULL
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE `mission_beneficiaire` ADD CONSTRAINT FK_662A95A65AF81F68 FOREIGN KEY (beneficiaire_id) REFERENCES beneficiaire (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    DROP INDEX IDX_50159CA9BCF5E72D ON projet
        // SQL);
        //$this->addSql(<<<'SQL'
        //    ALTER TABLE projet CHANGE categorie_id relation_id INT DEFAULT NULL
        // SQL);
         //$this->addSql(<<<'SQL'
        //    ALTER TABLE projet ADD CONSTRAINT FK_50159CA93256915B FOREIGN KEY (relation_id) REFERENCES categorie_projet (id)
        // SQL);
        //$this->addSql(<<<'SQL'
        //    CREATE INDEX IDX_50159CA93256915B ON projet (relation_id)
        // c'estsjeSQL);
    }
}
