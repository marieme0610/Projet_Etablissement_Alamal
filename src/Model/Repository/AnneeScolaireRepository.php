<?php

namespace App\Model\Repository;

use App\Core\Database;
use App\Model\Entity\Annescolaire;

class AnneeScolaireRepository{
    private function __construct(){}

    public static function getAnneeActif(){
        $sql = "SELECT * FROM anneScolaires WHERE actif = 1";
        $query = Database::query($sql);
        $annee = Annescolaire::toEntity($query);

        return $annee;
        
    }

}