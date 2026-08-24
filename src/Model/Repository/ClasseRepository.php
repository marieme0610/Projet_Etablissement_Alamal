<?php

namespace App\Model\Repository;

use App\Core\Database;
use App\Model\Entity\Classe;

class ClasseRepository{
    private function __construct(){}

    public static function getAllClasses(){
        $sql = "SELECT * FROM classes";
        $query = Database::query($sql, false);

        return array_map(fn($classe)=>Classe::toEntity($classe),$query);

    }

}