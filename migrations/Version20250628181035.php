<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration pour ajouter la colonne categorie_id dans la table projet
 */
final class Version20250628181035 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout de la colonne categorie_id dans la table projet';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE projet ADD categorie_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_501558C5BC18272 FOREIGN KEY (categorie_id) REFERENCES categorie_projet (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_501558C5BC18272 ON projet (categorie_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_501558C5BC18272');
        $this->addSql('DROP INDEX IDX_501558C5BC18272 ON projet');
        $this->addSql('ALTER TABLE projet DROP categorie_id');
        $this->addSql(<<<'SQL'
            ALTER TABLE budget DROP FOREIGN KEY FK_73F2F77BC18272
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE rapport DROP FOREIGN KEY FK_BE34A09CC18272
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE budget
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE rapport
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE seuil_alerte
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE tableau_de_bord
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE campagne DROP FOREIGN KEY FK_539B5D16C18272
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_539B5D16C18272 ON campagne
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE campagne ADD relation_id INT DEFAULT NULL, DROP projet_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE campagne ADD CONSTRAINT FK_539B5D163256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_539B5D163256915B ON campagne (relation_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don CHANGE projet_id projet_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evenement DROP FOREIGN KEY FK_B26681EC18272
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B26681EC18272 ON evenement
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evenement ADD relation_id INT DEFAULT NULL, DROP projet_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evenement ADD CONSTRAINT FK_B26681E3256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B26681E3256915B ON evenement (relation_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission DROP FOREIGN KEY FK_9067F23CC18272
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9067F23CC18272 ON mission
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission ADD relation_id INT DEFAULT NULL, DROP projet_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission ADD CONSTRAINT FK_9067F23C3256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9067F23C3256915B ON mission (relation_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6E77B7C09
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_662A95A6E77B7C09 ON `mission_beneficiaire`
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` CHANGE benevole_id beneficiaire_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` ADD CONSTRAINT FK_662A95A65AF81F68 FOREIGN KEY (beneficiaire_id) REFERENCES beneficiaire (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_662A95A65AF81F68 ON `mission_beneficiaire` (beneficiaire_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet DROP FOREIGN KEY FK_50159CA9BCF5E72D
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_50159CA9BCF5E72D ON projet
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet CHANGE categorie_id relation_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet ADD CONSTRAINT FK_50159CA93256915B FOREIGN KEY (relation_id) REFERENCES categorie_projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_50159CA93256915B ON projet (relation_id)
        SQL);
    }
}
