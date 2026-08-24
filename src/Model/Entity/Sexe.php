<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "sexes"
 */
class Sexe
{
    private int $id;
    private string $libelle;

    public function __construct(int $id, string $libelle)
    {
        $this->id = $id;
        $this->libelle = $libelle;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Sexe.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            libelle: (string)($data->libelle ?? null)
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

    public function getLibelle(): string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): self
    {
        $this->libelle = $libelle;
        return $this;
    }
}
