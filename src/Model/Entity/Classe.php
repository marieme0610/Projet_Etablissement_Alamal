<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "classes"
 */
class Classe
{
    private int $id;
    private string $nomClasse;
    private string $nomNiveau;

    public function __construct(int $id, string $nomClasse, string $nomNiveau)
    {
        $this->id = $id;
        $this->nomClasse = $nomClasse;
        $this->nomNiveau = $nomNiveau;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Classe.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            nomClasse: (string)($data->nom_classe ?? null),
            nomNiveau: (string)($data->nom_niveau ?? null)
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

    public function getNomClasse(): string
    {
        return $this->nomClasse;
    }

    public function setNomClasse(string $nomClasse): self
    {
        $this->nomClasse = $nomClasse;
        return $this;
    }

    public function getNomNiveau(): string
    {
        return $this->nomNiveau;
    }

    public function setNomNiveau(string $nomNiveau): self
    {
        $this->nomNiveau = $nomNiveau;
        return $this;
    }
}
