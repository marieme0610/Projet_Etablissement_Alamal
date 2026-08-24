<?php

namespace App\Model\DTO;

readonly class InscriptionList
{
    public function __construct(
        public string $nomComplet,
        public string $matricule,
        public string $dateNaissance,
        public string $nomClasse,
        public string $nomNiveau,
        public string $nomEtablissement,
        public string $nomTuteur,
        public string $telephoneTuteur,
        public string $nomStatut,
        public int $totalpage,
    ) {}

    public static function toEntity(\stdClass $data): self
    {
        return new self(
            nomComplet: $data->nomcomplet,
            matricule: $data->matricule,
            dateNaissance: $data->date_naissance,
            nomClasse: $data->nom_classe,
            nomNiveau: $data->nom_niveau,
            nomEtablissement: $data->nom_etablissement,
            nomTuteur: $data->nomtuteur,
            telephoneTuteur: $data->telephone,
            nomStatut: $data->nom_statut,
            totalpage: $data->totalpage,
        );
    }
}