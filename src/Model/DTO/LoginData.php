<?php

namespace App\Model\DTO;

readonly class LoginData{
    public function __construct(
        public string $erreur = '',
    ){}
}

