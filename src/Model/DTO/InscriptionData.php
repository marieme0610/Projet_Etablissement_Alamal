<?php

namespace App\Model\DTO;

class InscriptionData{
    public function __construct(
        public array $inscrits = [] ,
        public array $classes = [] ,
        public array $statuts = [] ,
        public FilterSearch $filters,
        public int $nbrEleve,
        public Pagable $infoPage,
    ){}
}