<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "annescolaires"
 */
class Annescolaire
{
    private int $id;
    private string $anneeInterval;
    private ?int $actif;

    public function __construct(int $id, string $anneeInterval, ?int $actif = null)
    {
        $this->id = $id;
        $this->anneeInterval = $anneeInterval;
        $this->actif = $actif;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Annescolaire.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            anneeInterval: (string)($data->annee_interval ?? null),
            actif: isset($data->actif) ? (int)$data->actif : null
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

    public function getAnneeInterval(): string
    {
        return $this->anneeInterval;
    }

    public function setAnneeInterval(string $anneeInterval): self
    {
        $this->anneeInterval = $anneeInterval;
        return $this;
    }

    public function getActif(): ?int
    {
        return $this->actif;
    }

    public function setActif(?int $actif): self
    {
        $this->actif = $actif;
        return $this;
    }
}
