<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250623062057 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6E77B7C09
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` ADD CONSTRAINT FK_662A95A6E77B7C09 FOREIGN KEY (benevole_id) REFERENCES benevole (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6E77B7C09
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `mission_beneficiaire` DROP FOREIGN KEY FK_662A95A6BE6CAE90
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE benevole
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE `mission_beneficiaire`
        SQL);
    }
}
