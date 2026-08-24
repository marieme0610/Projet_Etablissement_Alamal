<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "documents"
 * Relations : inscription -> Inscription, typeDocument -> TypesDocument, statutDocument -> StatutsDocument
 */
class Document
{
    private int $id;
    private Inscription $inscription;
    private TypesDocument $typeDocument;
    private StatutsDocument $statutDocument;
    private ?string $nomFichier;
    private ?string $cheminFichier;
    private ?string $dateDepot;

    public function __construct(int $id, Inscription $inscription, TypesDocument $typeDocument, StatutsDocument $statutDocument, ?string $nomFichier = null, ?string $cheminFichier = null, ?string $dateDepot = null)
    {
        $this->id = $id;
        $this->inscription = $inscription;
        $this->typeDocument = $typeDocument;
        $this->statutDocument = $statutDocument;
        $this->nomFichier = $nomFichier;
        $this->cheminFichier = $cheminFichier;
        $this->dateDepot = $dateDepot;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Document.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            inscription: Inscription::toEntity($data),
            typeDocument: TypesDocument::toEntity($data),
            statutDocument: StatutsDocument::toEntity($data),
            nomFichier: isset($data->nom_fichier) ? (string)$data->nom_fichier : null,
            cheminFichier: isset($data->chemin_fichier) ? (string)$data->chemin_fichier : null,
            dateDepot: isset($data->date_depot) ? (string)$data->date_depot : null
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

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function setInscription(Inscription $inscription): self
    {
        $this->inscription = $inscription;
        return $this;
    }

    public function getTypeDocument(): TypesDocument
    {
        return $this->typeDocument;
    }

    public function setTypeDocument(TypesDocument $typeDocument): self
    {
        $this->typeDocument = $typeDocument;
        return $this;
    }

    public function getStatutDocument(): StatutsDocument
    {
        return $this->statutDocument;
    }

    public function setStatutDocument(StatutsDocument $statutDocument): self
    {
        $this->statutDocument = $statutDocument;
        return $this;
    }

    public function getNomFichier(): ?string
    {
        return $this->nomFichier;
    }

    public function setNomFichier(?string $nomFichier): self
    {
        $this->nomFichier = $nomFichier;
        return $this;
    }

    public function getCheminFichier(): ?string
    {
        return $this->cheminFichier;
    }

    public function setCheminFichier(?string $cheminFichier): self
    {
        $this->cheminFichier = $cheminFichier;
        return $this;
    }

    public function getDateDepot(): ?string
    {
        return $this->dateDepot;
    }

    public function setDateDepot(?string $dateDepot): self
    {
        $this->dateDepot = $dateDepot;
        return $this;
    }
}
