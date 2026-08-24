<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "eleves"
 * Relations : tuteur -> Tuteur, sexe -> Sexe
 */
class Eleve
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $dateNaissance;
    private ?string $telephone;
    private string $matricule;
    private Tuteur $tuteur;
    private ?string $lieuNaissance;
    private ?Sexe $sexe;

    public function __construct(int $id, string $nom, string $prenom, string $dateNaissance, ?string $telephone = null, string $matricule, Tuteur $tuteur, ?string $lieuNaissance = null, ?Sexe $sexe = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->telephone = $telephone;
        $this->matricule = $matricule;
        $this->tuteur = $tuteur;
        $this->lieuNaissance = $lieuNaissance;
        $this->sexe = $sexe;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Eleve.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            nom: (string)($data->nom ?? null),
            prenom: (string)($data->prenom ?? null),
            dateNaissance: (string)($data->date_naissance ?? null),
            telephone: isset($data->telephone) ? (string)$data->telephone : null,
            matricule: (string)($data->matricule ?? null),
            tuteur: Tuteur::toEntity($data),
            lieuNaissance: isset($data->lieu_naissance) ? (string)$data->lieu_naissance : null,
            sexe: !empty($data->sexe_id) ? Sexe::toEntity($data) : null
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

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getDateNaissance(): string
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(string $dateNaissance): self
    {
        $this->dateNaissance = $dateNaissance;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): self
    {
        $this->matricule = $matricule;
        return $this;
    }

    public function getTuteur(): Tuteur
    {
        return $this->tuteur;
    }

    public function setTuteur(Tuteur $tuteur): self
    {
        $this->tuteur = $tuteur;
        return $this;
    }

    public function getLieuNaissance(): ?string
    {
        return $this->lieuNaissance;
    }

    public function setLieuNaissance(?string $lieuNaissance): self
    {
        $this->lieuNaissance = $lieuNaissance;
        return $this;
    }

    public function getSexe(): ?Sexe
    {
        return $this->sexe;
    }

    public function setSexe(?Sexe $sexe): self
    {
        $this->sexe = $sexe;
        return $this;
    }
}
