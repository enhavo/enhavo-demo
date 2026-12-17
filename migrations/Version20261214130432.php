<?php

declare(strict_types=1);

namespace App\Migration;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261214130432 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'ACME blocks, contact form fields, team member role';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE app_highlights_block_item (id INT AUTO_INCREMENT NOT NULL, picture_id INT DEFAULT NULL, position INT DEFAULT NULL, meta VARCHAR(255) DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, text VARCHAR(255) DEFAULT NULL, buttonLabel VARCHAR(255) DEFAULT NULL, buttonUrl VARCHAR(255) DEFAULT NULL, highlightsBlock_id INT DEFAULT NULL, INDEX IDX_854FCDEE167B5FDD (highlightsBlock_id), INDEX IDX_854FCDEEEE45BDBF (picture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_image_tiles_block_item (id INT AUTO_INCREMENT NOT NULL, picture_id INT DEFAULT NULL, position INT DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, text VARCHAR(255) DEFAULT NULL, imageTilesBlock_id INT DEFAULT NULL, INDEX IDX_4E8614ADF2BF5CD1 (imageTilesBlock_id), INDEX IDX_4E8614ADEE45BDBF (picture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_project_stack_block_item (id INT AUTO_INCREMENT NOT NULL, picture_id INT DEFAULT NULL, position INT DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, meta VARCHAR(255) DEFAULT NULL, link VARCHAR(255) DEFAULT NULL, projectStackBlock_id INT DEFAULT NULL, INDEX IDX_D8E4BB9CEC81F7BD (projectStackBlock_id), INDEX IDX_D8E4BB9CEE45BDBF (picture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_video_stage_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, poster_id INT DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, videoDesktop_id INT DEFAULT NULL, videoMobile_id INT DEFAULT NULL, INDEX IDX_807B39D8460D9FD7 (node_id), INDEX IDX_807B39D83F4C4A56 (videoDesktop_id), INDEX IDX_807B39D8BCB5B734 (videoMobile_id), INDEX IDX_807B39D85BB66C05 (poster_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_wide_picture_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, picture_id INT DEFAULT NULL, INDEX IDX_DCFC5A27460D9FD7 (node_id), INDEX IDX_DCFC5A27EE45BDBF (picture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_faq_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, headline VARCHAR(255) DEFAULT NULL, INDEX IDX_8FA01212460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_faq_block_item (id INT AUTO_INCREMENT NOT NULL, position INT DEFAULT NULL, question VARCHAR(255) DEFAULT NULL, answer LONGTEXT DEFAULT NULL, faqBlock_id INT DEFAULT NULL, INDEX IDX_C76DD7177FA26A7C (faqBlock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_project_table_block_item (id INT AUTO_INCREMENT NOT NULL, position INT DEFAULT NULL, project VARCHAR(255) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, area VARCHAR(255) DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, projectTableBlock_id INT DEFAULT NULL, INDEX IDX_E0D841DDA5628D17 (projectTableBlock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_form_block_office (id INT AUTO_INCREMENT NOT NULL, position INT DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, formBlock_id INT DEFAULT NULL, INDEX IDX_F6FDDB7455BF611C (formBlock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_steps_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, headline VARCHAR(255) DEFAULT NULL, INDEX IDX_75C5C390460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_image_tiles_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, INDEX IDX_212095F2460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_project_table_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, headline VARCHAR(255) DEFAULT NULL, INDEX IDX_19964564460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_icon_list_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, headline VARCHAR(255) DEFAULT NULL, INDEX IDX_F35D2CD8460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_highlights_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, headline VARCHAR(255) DEFAULT NULL, linkLabel VARCHAR(255) DEFAULT NULL, linkUrl VARCHAR(255) DEFAULT NULL, INDEX IDX_2441FC2A460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_ticker_block_item (id INT AUTO_INCREMENT NOT NULL, position INT DEFAULT NULL, text VARCHAR(255) DEFAULT NULL, tickerBlock_id INT DEFAULT NULL, INDEX IDX_19EED4E1B0521FF (tickerBlock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_project_stack_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, headline VARCHAR(255) DEFAULT NULL, linkLabel VARCHAR(255) DEFAULT NULL, linkUrl VARCHAR(255) DEFAULT NULL, INDEX IDX_41B84F7F460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_ticker_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, INDEX IDX_A75DB12460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_steps_block_item (id INT AUTO_INCREMENT NOT NULL, position INT DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, text VARCHAR(255) DEFAULT NULL, stepsBlock_id INT DEFAULT NULL, INDEX IDX_32ECEAE5445B9382 (stepsBlock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_cta_block (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, look VARCHAR(255) DEFAULT NULL, overline VARCHAR(255) DEFAULT NULL, text VARCHAR(255) DEFAULT NULL, buttonLabel VARCHAR(255) DEFAULT NULL, buttonUrl VARCHAR(255) DEFAULT NULL, INDEX IDX_96B2F4DC460D9FD7 (node_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_icon_list_block_item (id INT AUTO_INCREMENT NOT NULL, position INT DEFAULT NULL, icon VARCHAR(255) DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, text VARCHAR(255) DEFAULT NULL, iconListBlock_id INT DEFAULT NULL, INDEX IDX_4AAA7E86AEE6CB1A (iconListBlock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE app_highlights_block_item ADD CONSTRAINT FK_854FCDEE167B5FDD FOREIGN KEY (highlightsBlock_id) REFERENCES app_highlights_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_highlights_block_item ADD CONSTRAINT FK_854FCDEEEE45BDBF FOREIGN KEY (picture_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_image_tiles_block_item ADD CONSTRAINT FK_4E8614ADF2BF5CD1 FOREIGN KEY (imageTilesBlock_id) REFERENCES app_image_tiles_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_image_tiles_block_item ADD CONSTRAINT FK_4E8614ADEE45BDBF FOREIGN KEY (picture_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_project_stack_block_item ADD CONSTRAINT FK_D8E4BB9CEC81F7BD FOREIGN KEY (projectStackBlock_id) REFERENCES app_project_stack_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_project_stack_block_item ADD CONSTRAINT FK_D8E4BB9CEE45BDBF FOREIGN KEY (picture_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_video_stage_block ADD CONSTRAINT FK_807B39D8460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_video_stage_block ADD CONSTRAINT FK_807B39D83F4C4A56 FOREIGN KEY (videoDesktop_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_video_stage_block ADD CONSTRAINT FK_807B39D8BCB5B734 FOREIGN KEY (videoMobile_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_video_stage_block ADD CONSTRAINT FK_807B39D85BB66C05 FOREIGN KEY (poster_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_wide_picture_block ADD CONSTRAINT FK_DCFC5A27460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_wide_picture_block ADD CONSTRAINT FK_DCFC5A27EE45BDBF FOREIGN KEY (picture_id) REFERENCES media_file (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_faq_block ADD CONSTRAINT FK_8FA01212460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_faq_block_item ADD CONSTRAINT FK_C76DD7177FA26A7C FOREIGN KEY (faqBlock_id) REFERENCES app_faq_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_project_table_block_item ADD CONSTRAINT FK_E0D841DDA5628D17 FOREIGN KEY (projectTableBlock_id) REFERENCES app_project_table_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_form_block_office ADD CONSTRAINT FK_F6FDDB7455BF611C FOREIGN KEY (formBlock_id) REFERENCES app_form_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_steps_block ADD CONSTRAINT FK_75C5C390460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_image_tiles_block ADD CONSTRAINT FK_212095F2460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_project_table_block ADD CONSTRAINT FK_19964564460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_icon_list_block ADD CONSTRAINT FK_F35D2CD8460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_highlights_block ADD CONSTRAINT FK_2441FC2A460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_ticker_block_item ADD CONSTRAINT FK_19EED4E1B0521FF FOREIGN KEY (tickerBlock_id) REFERENCES app_ticker_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_project_stack_block ADD CONSTRAINT FK_41B84F7F460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_ticker_block ADD CONSTRAINT FK_A75DB12460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_steps_block_item ADD CONSTRAINT FK_32ECEAE5445B9382 FOREIGN KEY (stepsBlock_id) REFERENCES app_steps_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_cta_block ADD CONSTRAINT FK_96B2F4DC460D9FD7 FOREIGN KEY (node_id) REFERENCES block_node (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE app_icon_list_block_item ADD CONSTRAINT FK_4AAA7E86AEE6CB1A FOREIGN KEY (iconListBlock_id) REFERENCES app_icon_list_block (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE app_contact_form ADD name VARCHAR(255) DEFAULT NULL, ADD company VARCHAR(255) DEFAULT NULL, ADD projectType VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE app_team_member ADD role VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE app_highlights_block_item DROP FOREIGN KEY FK_854FCDEE167B5FDD');
        $this->addSql('ALTER TABLE app_highlights_block_item DROP FOREIGN KEY FK_854FCDEEEE45BDBF');
        $this->addSql('ALTER TABLE app_image_tiles_block_item DROP FOREIGN KEY FK_4E8614ADF2BF5CD1');
        $this->addSql('ALTER TABLE app_image_tiles_block_item DROP FOREIGN KEY FK_4E8614ADEE45BDBF');
        $this->addSql('ALTER TABLE app_project_stack_block_item DROP FOREIGN KEY FK_D8E4BB9CEC81F7BD');
        $this->addSql('ALTER TABLE app_project_stack_block_item DROP FOREIGN KEY FK_D8E4BB9CEE45BDBF');
        $this->addSql('ALTER TABLE app_video_stage_block DROP FOREIGN KEY FK_807B39D8460D9FD7');
        $this->addSql('ALTER TABLE app_video_stage_block DROP FOREIGN KEY FK_807B39D83F4C4A56');
        $this->addSql('ALTER TABLE app_video_stage_block DROP FOREIGN KEY FK_807B39D8BCB5B734');
        $this->addSql('ALTER TABLE app_video_stage_block DROP FOREIGN KEY FK_807B39D85BB66C05');
        $this->addSql('ALTER TABLE app_wide_picture_block DROP FOREIGN KEY FK_DCFC5A27460D9FD7');
        $this->addSql('ALTER TABLE app_wide_picture_block DROP FOREIGN KEY FK_DCFC5A27EE45BDBF');
        $this->addSql('ALTER TABLE app_faq_block DROP FOREIGN KEY FK_8FA01212460D9FD7');
        $this->addSql('ALTER TABLE app_faq_block_item DROP FOREIGN KEY FK_C76DD7177FA26A7C');
        $this->addSql('ALTER TABLE app_project_table_block_item DROP FOREIGN KEY FK_E0D841DDA5628D17');
        $this->addSql('ALTER TABLE app_form_block_office DROP FOREIGN KEY FK_F6FDDB7455BF611C');
        $this->addSql('ALTER TABLE app_steps_block DROP FOREIGN KEY FK_75C5C390460D9FD7');
        $this->addSql('ALTER TABLE app_image_tiles_block DROP FOREIGN KEY FK_212095F2460D9FD7');
        $this->addSql('ALTER TABLE app_project_table_block DROP FOREIGN KEY FK_19964564460D9FD7');
        $this->addSql('ALTER TABLE app_icon_list_block DROP FOREIGN KEY FK_F35D2CD8460D9FD7');
        $this->addSql('ALTER TABLE app_highlights_block DROP FOREIGN KEY FK_2441FC2A460D9FD7');
        $this->addSql('ALTER TABLE app_ticker_block_item DROP FOREIGN KEY FK_19EED4E1B0521FF');
        $this->addSql('ALTER TABLE app_project_stack_block DROP FOREIGN KEY FK_41B84F7F460D9FD7');
        $this->addSql('ALTER TABLE app_ticker_block DROP FOREIGN KEY FK_A75DB12460D9FD7');
        $this->addSql('ALTER TABLE app_steps_block_item DROP FOREIGN KEY FK_32ECEAE5445B9382');
        $this->addSql('ALTER TABLE app_cta_block DROP FOREIGN KEY FK_96B2F4DC460D9FD7');
        $this->addSql('ALTER TABLE app_icon_list_block_item DROP FOREIGN KEY FK_4AAA7E86AEE6CB1A');
        $this->addSql('ALTER TABLE app_contact_form DROP name, DROP company, DROP projectType');
        $this->addSql('ALTER TABLE app_team_member DROP role');
        $this->addSql('DROP TABLE app_highlights_block_item');
        $this->addSql('DROP TABLE app_image_tiles_block_item');
        $this->addSql('DROP TABLE app_project_stack_block_item');
        $this->addSql('DROP TABLE app_video_stage_block');
        $this->addSql('DROP TABLE app_wide_picture_block');
        $this->addSql('DROP TABLE app_faq_block');
        $this->addSql('DROP TABLE app_faq_block_item');
        $this->addSql('DROP TABLE app_project_table_block_item');
        $this->addSql('DROP TABLE app_form_block_office');
        $this->addSql('DROP TABLE app_steps_block');
        $this->addSql('DROP TABLE app_image_tiles_block');
        $this->addSql('DROP TABLE app_project_table_block');
        $this->addSql('DROP TABLE app_icon_list_block');
        $this->addSql('DROP TABLE app_highlights_block');
        $this->addSql('DROP TABLE app_ticker_block_item');
        $this->addSql('DROP TABLE app_project_stack_block');
        $this->addSql('DROP TABLE app_ticker_block');
        $this->addSql('DROP TABLE app_steps_block_item');
        $this->addSql('DROP TABLE app_cta_block');
        $this->addSql('DROP TABLE app_icon_list_block_item');
    }
}
