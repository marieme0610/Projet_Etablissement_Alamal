<?php

namespace App\Model\Repository;

use App\Core\Database;
use App\Core\Debug;
use \App\Model\DTO\InscriptionList;
use \App\Model\DTO\FilterSearch;
use \App\Model\DTO\Pagable;


class InscriptionRepository{
    private function __construct(){}

    public static function getAllInscrit(FilterSearch $filters,int $actif,Pagable $infoPage){
        $where = 'an.actif = :actif';
        $params['actif'] = $actif;
        foreach ($filters as $key => $filter) {
            if(!empty($filter)){
                if($key == "search"){
                $where .= " AND ev.nom ILIKE  :search OR
                            concat(ev.prenom, ' ', ev.nom) ILIKE :search OR
                            concat(tut.prenom, ' ', tut.nom) ILIKE :search OR
                            ev.prenom ILIKE :search OR
                            ev.matricule ILIKE :search OR
                            tut.prenom ILIKE :search OR
                            tut.nom ILIKE :search";
                $params[$key] = "%".$filter."%";            
                }
                else{
                    $where .= " AND $key.id = :$key";
                    $params[$key] = $filter;
                   
                 }
            }
        }

        $offset = ($infoPage->page -1) * $infoPage->limite;
        $params['limit']= $infoPage->limite;
        $params['offset']= $offset;
        // Debug::dd($params);
        $sql= "SELECT COUNT(ev.id) OVER() AS totalpage,
                concat(ev.prenom,' ',ev.nom) AS nomcomplet,
                ev.matricule,ev.date_naissance,classes.nom_classe ,
                classes.nom_niveau,eta.nom AS nom_etablissement,
                concat(tut.nom ,' ',tut.prenom )AS nomtuteur,
                tut.telephone, statuts_inscriptions.nom_statut 
                FROM inscriptions i
                INNER JOIN eleves ev ON ev.id = i.eleve_id
                INNER JOIN classes  ON classes.id = i.classe_id
                INNER JOIN tuteurs tut ON tut.id = ev.tuteur_id
                INNER JOIN statuts_inscriptions  ON statuts_inscriptions.id = i.statut_id
                INNER JOIN etablissements eta ON eta.id = i.etablissement
                INNER JOIN anneScolaires an ON an.id = i. anne_scolaire_id
                WHERE $where LIMIT :limit OFFSET :offset";

      
        $query = Database::executeQuery( $sql,  $params, false);

        return array_map(fn($inscription)=>InscriptionList::toEntity($inscription),$query);      
    }
}