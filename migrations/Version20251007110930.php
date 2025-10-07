<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251007110930 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE action_realisee ADD projet_id INT DEFAULT NULL, ADD titre VARCHAR(255) NOT NULL, ADD date_fin DATE DEFAULT NULL, ADD contexte LONGTEXT NOT NULL, ADD objectif LONGTEXT NOT NULL, ADD activites LONGTEXT NOT NULL, ADD montant_total NUMERIC(12, 2) DEFAULT NULL, ADD partenaires LONGTEXT DEFAULT NULL, ADD bilan LONGTEXT DEFAULT NULL, ADD statut VARCHAR(20) NOT NULL, DROP type, DROP description, DROP beneficiaires, CHANGE date date_debut DATE NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE action_realisee ADD CONSTRAINT FK_2FAF78A6C18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2FAF78A6C18272 ON action_realisee (projet_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE action_realisee DROP FOREIGN KEY FK_2FAF78A6C18272
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2FAF78A6C18272 ON action_realisee
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE action_realisee ADD type VARCHAR(50) NOT NULL, ADD description LONGTEXT NOT NULL, ADD beneficiaires LONGTEXT NOT NULL, DROP projet_id, DROP titre, DROP date_fin, DROP contexte, DROP objectif, DROP activites, DROP montant_total, DROP partenaires, DROP bilan, DROP statut, CHANGE date_debut date DATE NOT NULL
        SQL);
    }
}
