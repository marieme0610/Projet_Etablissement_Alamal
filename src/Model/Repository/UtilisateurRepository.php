<?php

namespace App\Model\Repository;
use App\Core\Database;
use App\Core\Debug;
use App\Model\Entity\Utilisateur;
// require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

class UtilisateurRepository{

    private function __construct(){}
    public static function findUserByEmail(string $email){
        $sql = "SELECT u.*,r.* FROM utilisateurs u 
                INNER JOIN roles r ON r.id = u.role_id 
                WHERE email = :email";
        $query = Database::executeQuery( $sql,  ['email'=>$email]);


    if (!$query) {
        return null; // <-- ajoute cette vérification
    }
        $res = Utilisateur::toEntity($query);
        
        // Debug::dd($res);
        return $res;
    }
}

// UtilisateurRepository::findUserByEmail('awa.ndiaye@gmail.com');