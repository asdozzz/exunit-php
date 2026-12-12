<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261212000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create todo table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE todo (id SERIAL NOT NULL, title VARCHAR(255) NOT NULL, completed BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql("COMMENT ON COLUMN todo.created_at IS '(DC2Type:datetime_immutable)'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE todo');
    }
}
