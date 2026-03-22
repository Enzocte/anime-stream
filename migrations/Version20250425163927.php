<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250425163927 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE anime_categories CHANGE anime_id anime_id INT NOT NULL, CHANGE categorie_id categorie_id INT NOT NULL, ADD PRIMARY KEY (anime_id, categorie_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE anime_categories RENAME INDEX anime_id TO IDX_3D45DC78794BBE89
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE anime_categories RENAME INDEX categorie_id TO IDX_3D45DC78BCF5E72D
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX `primary` ON anime_categories
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE anime_categories CHANGE anime_id anime_id INT DEFAULT NULL, CHANGE categorie_id categorie_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE anime_categories RENAME INDEX idx_3d45dc78794bbe89 TO anime_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE anime_categories RENAME INDEX idx_3d45dc78bcf5e72d TO categorie_id
        SQL);
    }
}
