<?php

declare(strict_types=1);

namespace App\Migration;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add translation tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE translation_translation_file (id INT AUTO_INCREMENT NOT NULL, file_id INT DEFAULT NULL, class VARCHAR(255) DEFAULT NULL, property VARCHAR(255) DEFAULT NULL, refId INT DEFAULT NULL, locale VARCHAR(255) DEFAULT NULL, INDEX IDX_EC79D9C993CB796C (file_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE translation_translation (id INT AUTO_INCREMENT NOT NULL, class VARCHAR(255) DEFAULT NULL, property VARCHAR(255) DEFAULT NULL, refId INT DEFAULT NULL, locale VARCHAR(255) DEFAULT NULL, translation LONGTEXT DEFAULT NULL, INDEX IDX_REFERENCE (refId, class, property, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE translation_translation_route (id INT AUTO_INCREMENT NOT NULL, route_id INT DEFAULT NULL, locale VARCHAR(255) NOT NULL, property VARCHAR(255) NOT NULL, INDEX IDX_FDABACE634ECB4E6 (route_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE translation_translation_file ADD CONSTRAINT FK_EC79D9C993CB796C FOREIGN KEY (file_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE translation_translation_route ADD CONSTRAINT FK_FDABACE634ECB4E6 FOREIGN KEY (route_id) REFERENCES routing_route (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE translation_translation_file DROP FOREIGN KEY FK_EC79D9C993CB796C');
        $this->addSql('ALTER TABLE translation_translation_route DROP FOREIGN KEY FK_FDABACE634ECB4E6');
        $this->addSql('DROP TABLE translation_translation_file');
        $this->addSql('DROP TABLE translation_translation');
        $this->addSql('DROP TABLE translation_translation_route');
    }
}
