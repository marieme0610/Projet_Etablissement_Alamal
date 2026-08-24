<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "bourses"
 */
class Bourse
{
    private int $id;
    private string $nomBourse;
    private float $tauxReduction;

    public function __construct(int $id, string $nomBourse, float $tauxReduction)
    {
        $this->id = $id;
        $this->nomBourse = $nomBourse;
        $this->tauxReduction = $tauxReduction;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Bourse.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            nomBourse: (string)($data->nom_bourse ?? null),
            tauxReduction: (float)($data->taux_reduction ?? null)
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

    public function getNomBourse(): string
    {
        return $this->nomBourse;
    }

    public function setNomBourse(string $nomBourse): self
    {
        $this->nomBourse = $nomBourse;
        return $this;
    }

    public function getTauxReduction(): float
    {
        return $this->tauxReduction;
    }

    public function setTauxReduction(float $tauxReduction): self
    {
        $this->tauxReduction = $tauxReduction;
        return $this;
    }
}
