<?php

namespace App\Model\DTO;

readonly class UserConnect{
    public function __construct(
        public int $id,
        public string $prenom,
        public string $nom,
        public string $role
    ){}
}