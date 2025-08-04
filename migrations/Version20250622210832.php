<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250622210832 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE don DROP FOREIGN KEY FK_F8F081D91BFA63C8
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don DROP FOREIGN KEY FK_F8F081D93256915B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_F8F081D93256915B ON don
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_F8F081D91BFA63C8 ON don
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don ADD projet_id INT DEFAULT NULL, ADD type_don_id INT DEFAULT NULL, DROP relation_id, DROP relations_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don ADD CONSTRAINT FK_F8F081D9C18272 FOREIGN KEY (projet_id) REFERENCES projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don ADD CONSTRAINT FK_F8F081D958EBFB59 FOREIGN KEY (type_don_id) REFERENCES type_don (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_F8F081D9C18272 ON don (projet_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_F8F081D958EBFB59 ON don (type_don_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE materiel DROP FOREIGN KEY FK_18D2B0913256915B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_18D2B0913256915B ON materiel
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE materiel CHANGE relation_id don_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE materiel ADD CONSTRAINT FK_18D2B0917B3C9061 FOREIGN KEY (don_id) REFERENCES don (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_18D2B0917B3C9061 ON materiel (don_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction CHANGE don_id don_id INT NOT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE don DROP FOREIGN KEY FK_F8F081D9C18272
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don DROP FOREIGN KEY FK_F8F081D958EBFB59
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_F8F081D9C18272 ON don
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_F8F081D958EBFB59 ON don
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don ADD relation_id INT DEFAULT NULL, ADD relations_id INT DEFAULT NULL, DROP projet_id, DROP type_don_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don ADD CONSTRAINT FK_F8F081D91BFA63C8 FOREIGN KEY (relations_id) REFERENCES type_don (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE don ADD CONSTRAINT FK_F8F081D93256915B FOREIGN KEY (relation_id) REFERENCES projet (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_F8F081D93256915B ON don (relation_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_F8F081D91BFA63C8 ON don (relations_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE materiel DROP FOREIGN KEY FK_18D2B0917B3C9061
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_18D2B0917B3C9061 ON materiel
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE materiel CHANGE don_id relation_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE materiel ADD CONSTRAINT FK_18D2B0913256915B FOREIGN KEY (relation_id) REFERENCES don (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_18D2B0913256915B ON materiel (relation_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE transaction CHANGE don_id don_id INT DEFAULT NULL
        SQL);
    }
}
