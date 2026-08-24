<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "transferes"
 * Relations : inscription -> Inscription
 */
class Transfere
{
    private int $id;
    private ?string $typeTransfere;
    private ?string $etablissement;
    private Inscription $inscription;

    public function __construct(int $id, ?string $typeTransfere = null, ?string $etablissement = null, Inscription $inscription)
    {
        $this->id = $id;
        $this->typeTransfere = $typeTransfere;
        $this->etablissement = $etablissement;
        $this->inscription = $inscription;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Transfere.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            typeTransfere: isset($data->type_transfere) ? (string)$data->type_transfere : null,
            etablissement: isset($data->etablissement) ? (string)$data->etablissement : null,
            inscription: Inscription::toEntity($data)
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

    public function getTypeTransfere(): ?string
    {
        return $this->typeTransfere;
    }

    public function setTypeTransfere(?string $typeTransfere): self
    {
        $this->typeTransfere = $typeTransfere;
        return $this;
    }

    public function getEtablissement(): ?string
    {
        return $this->etablissement;
    }

    public function setEtablissement(?string $etablissement): self
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function setInscription(Inscription $inscription): self
    {
        $this->inscription = $inscription;
        return $this;
    }
}
