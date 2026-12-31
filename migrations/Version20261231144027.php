<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261231144027 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Creation de la table rendez_vous avec relation medecin';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE rendez_vous (
            id INT AUTO_INCREMENT NOT NULL,
            date_rendez_vous DATETIME NOT NULL,
            motif VARCHAR(255) NOT NULL,
            statut VARCHAR(255) NOT NULL,
            medecin_id INT NOT NULL,
            INDEX IDX_RENDEZ_VOUS_MEDECIN (medecin_id),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');

        $this->addSql('ALTER TABLE rendez_vous
            ADD CONSTRAINT FK_RENDEZ_VOUS_MEDECIN
            FOREIGN KEY (medecin_id) REFERENCES medecin (id)');
    }

  public function down(Schema $schema): void
{
    $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_RENDEZ_VOUS_MEDECIN');
    $this->addSql('DROP INDEX IDX_65E8AA0A4F31A84 ON rendez_vous');
    $this->addSql('CREATE INDEX idx_rendez_vous_medecin ON rendez_vous (medecin_id)');
    $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_RENDEZ_VOUS_MEDECIN FOREIGN KEY (medecin_id) REFERENCES medecin (id)');
}
}
