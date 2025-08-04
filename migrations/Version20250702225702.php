<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250702225702 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE message_equipe (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, contenu LONGTEXT NOT NULL, date DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6E77B7C09 FOREIGN KEY (benevole_id) REFERENCES benevole (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet DROP FOREIGN KEY FK_501558C5BC18272
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_501558C5BC18272 ON projet
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet DROP categorie_id, DROP etat
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE type_don DROP description
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP TABLE message_equipe
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6E77B7C09
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet ADD categorie_id INT DEFAULT NULL, ADD etat VARCHAR(20) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet ADD CONSTRAINT FK_501558C5BC18272 FOREIGN KEY (categorie_id) REFERENCES categorie_projet (id) ON DELETE SET NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_501558C5BC18272 ON projet (categorie_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE type_don ADD description VARCHAR(255) DEFAULT NULL
        SQL);
    }
}
