<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "matiereclasses"
 * Relations : classe -> Classe, matiere -> Matiere
 */
class Matiereclasse
{
    private int $id;
    private Classe $classe;
    private Matiere $matiere;

    public function __construct(int $id, Classe $classe, Matiere $matiere)
    {
        $this->id = $id;
        $this->classe = $classe;
        $this->matiere = $matiere;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Matiereclasse.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            classe: Classe::toEntity($data),
            matiere: Matiere::toEntity($data)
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

    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function setClasse(Classe $classe): self
    {
        $this->classe = $classe;
        return $this;
    }

    public function getMatiere(): Matiere
    {
        return $this->matiere;
    }

    public function setMatiere(Matiere $matiere): self
    {
        $this->matiere = $matiere;
        return $this;
    }
}
