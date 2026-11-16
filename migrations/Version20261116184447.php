<?php

declare(strict_types=1);

/**
 * This file is part of Portfolio project.
 * (c) Caroline Noyer <studio@carolinenoyer.fr>
 *
 * This source file is proprietary, all rights reserved.
 * See the LICENSE file bundled with this source code.
 */

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261116184447 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Replace skill.display and skill_type.deleted with a published flag';
    }

    public function up(Schema $schema): void
    {
        // skill: same meaning, rename the column to keep the values
        $this->addSql('ALTER TABLE skill CHANGE display published TINYINT(1) DEFAULT 0 NOT NULL');

        // skill_type: "deleted" becomes "published", values inverted
        $this->addSql('ALTER TABLE skill_type ADD published TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('UPDATE skill_type SET published = NOT deleted');
        $this->addSql('ALTER TABLE skill_type DROP deleted');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE skill CHANGE published display TINYINT(1) NOT NULL');

        $this->addSql('ALTER TABLE skill_type ADD deleted TINYINT(1) NOT NULL');
        $this->addSql('UPDATE skill_type SET deleted = NOT published');
        $this->addSql('ALTER TABLE skill_type DROP published');
    }
}
