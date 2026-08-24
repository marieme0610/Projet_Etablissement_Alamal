<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "roles"
 */
class Role
{
    private int $id;
    private string $nomRole;

    public function __construct(int $id, string $nomRole)
    {
        $this->id = $id;
        $this->nomRole = $nomRole;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Role.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            nomRole: (string)($data->nom_role ?? null)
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

    public function getNomRole(): string
    {
        return $this->nomRole;
    }

    public function setNomRole(string $nomRole): self
    {
        $this->nomRole = $nomRole;
        return $this;
    }
}
