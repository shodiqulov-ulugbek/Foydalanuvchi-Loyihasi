<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260611175734 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add user table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE book');
        $this->addSql('DROP TABLE category');
        $this->addSql('ALTER TABLE user ADD fullname VARCHAR(255) NOT NULL, ADD surname VARCHAR(255) NOT NULL, DROP email, DROP password, DROP given_name, DROP gender, DROP phone, DROP roles, DROP created_at, CHANGE age age INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE book (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, description VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_general_ci`, text LONGTEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE `user` ADD email VARCHAR(255) NOT NULL, ADD password VARCHAR(255) NOT NULL, ADD given_name VARCHAR(255) NOT NULL, ADD gender VARCHAR(255) NOT NULL, ADD phone VARCHAR(255) DEFAULT NULL, ADD roles JSON NOT NULL, ADD created_at DATETIME NOT NULL, DROP fullname, DROP surname, CHANGE age age SMALLINT DEFAULT NULL');
    }
}
