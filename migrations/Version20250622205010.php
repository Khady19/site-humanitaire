<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250622205010 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction DROP FOREIGN KEY FK_723705D13256915B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_723705D13256915B ON transaction
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction CHANGE relation_id don_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction ADD CONSTRAINT FK_723705D17B3C9061 FOREIGN KEY (don_id) REFERENCES don (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_723705D17B3C9061 ON transaction (don_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction DROP FOREIGN KEY FK_723705D17B3C9061
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_723705D17B3C9061 ON transaction
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction CHANGE don_id relation_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction ADD CONSTRAINT FK_723705D13256915B FOREIGN KEY (relation_id) REFERENCES don (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_723705D13256915B ON transaction (relation_id)
        SQL);
    }
}
