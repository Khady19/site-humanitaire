<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250628181200 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout de la colonne categorie_id dans la table projet';
    }

    public function up(Schema $schema): void
    {
        // $this->addSql('ALTER TABLE projet ADD categorie_id INT DEFAULT NULL');
        // $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_501558C5BC18272 FOREIGN KEY (categorie_id) REFERENCES categorie_projet (id) ON DELETE SET NULL');
        // $this->addSql('CREATE INDEX IDX_501558C5BC18272 ON projet (categorie_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_501558C5BC18272');
        $this->addSql('DROP INDEX IDX_501558C5BC18272 ON projet');
        $this->addSql('ALTER TABLE projet DROP categorie_id');
    }
}
