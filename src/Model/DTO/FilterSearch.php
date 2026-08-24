<?php

namespace App\Model\DTO;

readonly class FilterSearch{

    public function __construct(
        public int $classes,
        public int $statuts_inscriptions,
        public string $search
    ){}
}