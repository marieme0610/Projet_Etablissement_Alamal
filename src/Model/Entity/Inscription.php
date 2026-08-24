<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "inscriptions"
 * Relations : eleve -> Eleve, classe -> Classe, niveau -> Niveaux, anneScolaire -> Annescolaire, statut -> StatutsInscription, etablissement -> Etablissement, bourse -> Bourse
 */
class Inscription
{
    private int $id;
    private string $dateInscription;
    private Eleve $eleve;
    private ?Classe $classe;
    private Niveaux $niveau;
    private Annescolaire $anneScolaire;
    private StatutsInscription $statut;
    private Etablissement $etablissement;
    private ?Bourse $bourse;

    public function __construct(int $id, string $dateInscription, Eleve $eleve, ?Classe $classe = null, Niveaux $niveau, Annescolaire $anneScolaire, StatutsInscription $statut, Etablissement $etablissement, ?Bourse $bourse = null)
    {
        $this->id = $id;
        $this->dateInscription = $dateInscription;
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->niveau = $niveau;
        $this->anneScolaire = $anneScolaire;
        $this->statut = $statut;
        $this->etablissement = $etablissement;
        $this->bourse = $bourse;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Inscription.
     * Les relations sont hydratées via ClasseListée::toEntity($data)
     * sur ce même $data -> la requête SQL doit donc fournir les
     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.
     */
    public static function toEntity(stdClass $data): self
    {
        return new self(
            id: (int)($data->id ?? null),
            dateInscription: (string)($data->date_inscription ?? null),
            eleve: Eleve::toEntity($data),
            classe: !empty($data->classe_id) ? Classe::toEntity($data) : null,
            niveau: Niveaux::toEntity($data),
            anneScolaire: Annescolaire::toEntity($data),
            statut: StatutsInscription::toEntity($data),
            etablissement: Etablissement::toEntity($data),
            bourse: !empty($data->bourse_id) ? Bourse::toEntity($data) : null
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

    public function getDateInscription(): string
    {
        return $this->dateInscription;
    }

    public function setDateInscription(string $dateInscription): self
    {
        $this->dateInscription = $dateInscription;
        return $this;
    }

    public function getEleve(): Eleve
    {
        return $this->eleve;
    }

    public function setEleve(Eleve $eleve): self
    {
        $this->eleve = $eleve;
        return $this;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): self
    {
        $this->classe = $classe;
        return $this;
    }

    public function getNiveau(): Niveaux
    {
        return $this->niveau;
    }

    public function setNiveau(Niveaux $niveau): self
    {
        $this->niveau = $niveau;
        return $this;
    }

    public function getAnneScolaire(): Annescolaire
    {
        return $this->anneScolaire;
    }

    public function setAnneScolaire(Annescolaire $anneScolaire): self
    {
        $this->anneScolaire = $anneScolaire;
        return $this;
    }

    public function getStatut(): StatutsInscription
    {
        return $this->statut;
    }

    public function setStatut(StatutsInscription $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getEtablissement(): Etablissement
    {
        return $this->etablissement;
    }

    public function setEtablissement(Etablissement $etablissement): self
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getBourse(): ?Bourse
    {
        return $this->bourse;
    }

    public function setBourse(?Bourse $bourse): self
    {
        $this->bourse = $bourse;
        return $this;
    }
}
