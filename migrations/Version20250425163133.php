<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250425163133 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, username VARCHAR(50) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), UNIQUE INDEX UNIQ_1D1C63B3F85E0677 (username), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_animes DROP FOREIGN KEY FK_E69DF0D3736CCD1F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_animes DROP FOREIGN KEY FK_E69DF0D3A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user_animes
        SQL);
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
            CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, username VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, roles JSON NOT NULL, password VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), UNIQUE INDEX UNIQ_8D93D649F85E0677 (username), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user_animes (user_id INT NOT NULL, animes_id INT NOT NULL, INDEX IDX_E69DF0D3736CCD1F (animes_id), INDEX IDX_E69DF0D3A76ED395 (user_id), PRIMARY KEY(user_id, animes_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_animes ADD CONSTRAINT FK_E69DF0D3736CCD1F FOREIGN KEY (animes_id) REFERENCES animes (id) ON UPDATE NO ACTION ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_animes ADD CONSTRAINT FK_E69DF0D3A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE utilisateur
        SQL);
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
