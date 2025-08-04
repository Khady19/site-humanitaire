<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250623194729 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Drop all foreign keys first
        // $this->addSql('ALTER TABLE mission_beneficiaire DROP FOREIGN KEY FK_662A95A6E77B7C09');
        // $this->addSql('ALTER TABLE mission_beneficiaire DROP FOREIGN KEY FK_662A95A6D3376723');
        
        // Add etat column
        // $this->addSql('ALTER TABLE projet ADD etat VARCHAR(20) NOT NULL');
        $this->addSql("UPDATE projet SET etat = 'en_cours'");
        
        // Re-add foreign keys
        // $this->addSql('ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6E77B7C09 FOREIGN KEY (benevole_id) REFERENCES benevole (id) ON DELETE CASCADE');
        // $this->addSql('ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6D3376723 FOREIGN KEY (mission_id) REFERENCES mission (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // Drop all foreign keys first
        // $this->addSql('ALTER TABLE mission_beneficiaire DROP FOREIGN KEY FK_662A95A6E77B7C09');
        // $this->addSql('ALTER TABLE mission_beneficiaire DROP FOREIGN KEY FK_662A95A6D3376723');
        
        // Drop etat column
        // $this->addSql('ALTER TABLE projet DROP etat');
        
        // Re-add foreign keys
        // $this->addSql('ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6E77B7C09 FOREIGN KEY (benevole_id) REFERENCES benevole (id) ON DELETE CASCADE');
        // $this->addSql('ALTER TABLE mission_beneficiaire ADD CONSTRAINT FK_662A95A6D3376723 FOREIGN KEY (mission_id) REFERENCES mission (id) ON DELETE CASCADE');
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_662A95A65AF81F68 ON `mission_beneficiaire` (beneficiaire_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE projet DROP etat
        SQL);
    }
}
