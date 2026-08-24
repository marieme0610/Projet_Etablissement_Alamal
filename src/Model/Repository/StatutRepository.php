<?php

namespace App\Model\Repository;

use App\Core\Database;
use App\Model\Entity\StatutsInscription;

class StatutRepository{
    private function __construct(){}

    public static function getAllStatuts(){
        $sql = "SELECT * FROM statuts_inscriptions";
        $query = Database::query($sql, false);

        return array_map(fn($statut)=>StatutsInscription::toEntity($statut),$query);

    }

}