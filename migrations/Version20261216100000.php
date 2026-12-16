<?php

declare(strict_types=1);

namespace App\Migration;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add button target to cta block';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE app_cta_block ADD buttonTarget VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE app_cta_block DROP buttonTarget');
    }
}
