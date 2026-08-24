<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "matieres"
 */
class Matiere
{
    private int $id;
    private string $nomMatiere;

    public function __construct(int $id, string $nomMatiere)
    {
        $this->id = $id;
        $this->nomMatiere = $nomMatiere;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Matiere.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            nomMatiere: (string)($data->nom_matiere ?? null)
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNomMatiere(): string
    {
        return $this->nomMatiere;
    }

    public function setNomMatiere(string $nomMatiere): self
    {
        $this->nomMatiere = $nomMatiere;
        return $this;
    }
}
