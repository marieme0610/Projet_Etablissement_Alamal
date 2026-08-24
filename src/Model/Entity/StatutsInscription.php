<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "statuts_inscriptions"
 */
class StatutsInscription
{
    private int $id;
    private ?string $nomStatut;

    public function __construct(int $id, ?string $nomStatut = null)
    {
        $this->id = $id;
        $this->nomStatut = $nomStatut;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance StatutsInscription.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            nomStatut: isset($data->nom_statut) ? (string)$data->nom_statut : null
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

    public function getNomStatut(): ?string
    {
        return $this->nomStatut;
    }

    public function setNomStatut(?string $nomStatut): self
    {
        $this->nomStatut = $nomStatut;
        return $this;
    }
}
