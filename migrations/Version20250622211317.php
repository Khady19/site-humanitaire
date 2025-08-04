<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250622211317 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE compte DROP FOREIGN KEY FK_CFF652603256915B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CFF652603256915B ON compte
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE compte ADD utilisateur_id INT NOT NULL, DROP relation_id, DROP administrateur
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE compte ADD CONSTRAINT FK_CFF65260FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CFF65260FB88E14F ON compte (utilisateur_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE compte DROP FOREIGN KEY FK_CFF65260FB88E14F
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CFF65260FB88E14F ON compte
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE compte ADD relation_id INT DEFAULT NULL, ADD administrateur VARCHAR(255) NOT NULL, DROP utilisateur_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE compte ADD CONSTRAINT FK_CFF652603256915B FOREIGN KEY (relation_id) REFERENCES utilisateur (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CFF652603256915B ON compte (relation_id)
        SQL);
    }
}
