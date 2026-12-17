<?php

declare(strict_types=1);

namespace App\Migration;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261214150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove old demo blocks and resources';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE app_abteilung DROP FOREIGN KEY FK_48EE568548704627');
        $this->addSql('ALTER TABLE app_logo_wall_block_item DROP FOREIGN KEY FK_21B214DB7971EAE0');
        $this->addSql('ALTER TABLE app_logo_wall_block_item DROP FOREIGN KEY FK_21B214DBB1847187');
        $this->addSql('ALTER TABLE app_logo_wall DROP FOREIGN KEY FK_C2BB2C28EE45BDBF');
        $this->addSql('ALTER TABLE app_swipe_teaser_block_item DROP FOREIGN KEY FK_8EFFFC71EE45BDBF');
        $this->addSql('ALTER TABLE app_swipe_teaser_block_item DROP FOREIGN KEY FK_8EFFFC71F034C974');
        $this->addSql('ALTER TABLE app_gallery_block_item DROP FOREIGN KEY FK_D6884D1B5CA9400F');
        $this->addSql('ALTER TABLE app_gallery_block_item DROP FOREIGN KEY FK_D6884D1BEE45BDBF');
        $this->addSql('ALTER TABLE app_jobs_block DROP FOREIGN KEY FK_721AEAB460D9FD7');
        $this->addSql('ALTER TABLE app_card_block DROP FOREIGN KEY FK_ED34CD98460D9FD7');
        $this->addSql('ALTER TABLE app_card_block DROP FOREIGN KEY FK_ED34CD98EA9FDD75');
        $this->addSql('ALTER TABLE app_logo_wall_block DROP FOREIGN KEY FK_BEB5B555460D9FD7');
        $this->addSql('ALTER TABLE app_swipe_teaser_block DROP FOREIGN KEY FK_EF900BD460D9FD7');
        $this->addSql('ALTER TABLE app_jobs_block_tag DROP FOREIGN KEY FK_1595C05713193496');
        $this->addSql('ALTER TABLE app_content_flex_block_item DROP FOREIGN KEY FK_603FB99AFADE5932');
        $this->addSql('ALTER TABLE app_content_flex_block_item DROP FOREIGN KEY FK_603FB99AEA9FDD75');
        $this->addSql('ALTER TABLE app_content_flex_block DROP FOREIGN KEY FK_8361F9F5460D9FD7');
        $this->addSql('ALTER TABLE app_nag_screen_block DROP FOREIGN KEY FK_D8A0F977460D9FD7');
        $this->addSql('ALTER TABLE app_quote_block DROP FOREIGN KEY FK_D7013CFF460D9FD7');
        $this->addSql('ALTER TABLE app_gallery_block DROP FOREIGN KEY FK_FDFB7AAD460D9FD7');
        $this->addSql('DROP TABLE app_abteilung');
        $this->addSql('DROP TABLE app_logo_wall_block_item');
        $this->addSql('DROP TABLE app_logo_wall');
        $this->addSql('DROP TABLE app_swipe_teaser_block_item');
        $this->addSql('DROP TABLE app_nag_screen');
        $this->addSql('DROP TABLE app_gallery_block_item');
        $this->addSql('DROP TABLE app_jobs_block');
        $this->addSql('DROP TABLE app_card_block');
        $this->addSql('DROP TABLE app_jobs');
        $this->addSql('DROP TABLE app_logo_wall_block');
        $this->addSql('DROP TABLE app_swipe_teaser_block');
        $this->addSql('DROP TABLE app_jobs_block_tag');
        $this->addSql('DROP TABLE app_content_flex_block_item');
        $this->addSql('DROP TABLE app_content_flex_block');
        $this->addSql('DROP TABLE app_nag_screen_block');
        $this->addSql('DROP TABLE app_quote_block');
        $this->addSql('DROP TABLE app_gallery_block');
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException();
    }
}
