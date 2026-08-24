<?php

declare(strict_types=1);

namespace App\Model\Entity;

use stdClass;

/**
 * Entité générée automatiquement à partir de la table "tuteurs"
 */
class Tuteur
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $email;
    private ?string $adresse;

    public function __construct(int $id, string $nom, string $prenom, string $telephone, ?string $email = null, ?string $adresse = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->adresse = $adresse;
    }

    /**
     * Transforme l'objet stdClass (résultat d'une requête, éventuellement
     * avec JOIN sur les tables liées) en instance Tuteur.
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
            telephone: (string)($data->telephone ?? null),
            email: isset($data->email) ? (string)$data->email : null,
            adresse: isset($data->adresse) ? (string)$data->adresse : null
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

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }
}
