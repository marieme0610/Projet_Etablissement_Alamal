<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "evaluations"
 * Relations : inscription -> Inscription, matiere -> Matiere, periode -> Periode, utilisateur -> Utilisateur, matiereClasse -> Matiereclasse
 */
class Evaluation
{
    private int $id;
    private ?Inscription $inscription;
    private ?Matiere $matiere;
    private ?Periode $periode;
    private ?float $devoir1;
    private ?float $devoir2;
    private ?float $composition;
    private Utilisateur $utilisateur;
    private Matiereclasse $matiereClasse;

    public function __construct(int $id, ?Inscription $inscription = null, ?Matiere $matiere = null, ?Periode $periode = null, ?float $devoir1 = null, ?float $devoir2 = null, ?float $composition = null, Utilisateur $utilisateur, Matiereclasse $matiereClasse)
    {
        $this->id = $id;
        $this->inscription = $inscription;
        $this->matiere = $matiere;
        $this->periode = $periode;
        $this->devoir1 = $devoir1;
        $this->devoir2 = $devoir2;
        $this->composition = $composition;
        $this->utilisateur = $utilisateur;
        $this->matiereClasse = $matiereClasse;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Evaluation.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            inscription: !empty($data->inscription_id) ? Inscription::toEntity($data) : null,
            matiere: !empty($data->matiere_id) ? Matiere::toEntity($data) : null,
            periode: !empty($data->periode_id) ? Periode::toEntity($data) : null,
            devoir1: isset($data->devoir1) ? (float)$data->devoir1 : null,
            devoir2: isset($data->devoir2) ? (float)$data->devoir2 : null,
            composition: isset($data->composition) ? (float)$data->composition : null,
            utilisateur: Utilisateur::toEntity($data),
            matiereClasse: Matiereclasse::toEntity($data)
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

    public function getInscription(): ?Inscription
    {
        return $this->inscription;
    }

    public function setInscription(?Inscription $inscription): self
    {
        $this->inscription = $inscription;
        return $this;
    }

    public function getMatiere(): ?Matiere
    {
        return $this->matiere;
    }

    public function setMatiere(?Matiere $matiere): self
    {
        $this->matiere = $matiere;
        return $this;
    }

    public function getPeriode(): ?Periode
    {
        return $this->periode;
    }

    public function setPeriode(?Periode $periode): self
    {
        $this->periode = $periode;
        return $this;
    }

    public function getDevoir1(): ?float
    {
        return $this->devoir1;
    }

    public function setDevoir1(?float $devoir1): self
    {
        $this->devoir1 = $devoir1;
        return $this;
    }

    public function getDevoir2(): ?float
    {
        return $this->devoir2;
    }

    public function setDevoir2(?float $devoir2): self
    {
        $this->devoir2 = $devoir2;
        return $this;
    }

    public function getComposition(): ?float
    {
        return $this->composition;
    }

    public function setComposition(?float $composition): self
    {
        $this->composition = $composition;
        return $this;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    public function getMatiereClasse(): Matiereclasse
    {
        return $this->matiereClasse;
    }

    public function setMatiereClasse(Matiereclasse $matiereClasse): self
    {
        $this->matiereClasse = $matiereClasse;
        return $this;
    }
}
