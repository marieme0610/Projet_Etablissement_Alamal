<?php

namespace App\Controller;
use App\Model\DTO\RenderView;
use App\Core\Debug;
use App\Core\SessionManager;
use App\Http\Request;
use App\Core\Validator;
use App\Model\DTO\InscriptionData;
use App\Model\DTO\FilterSearch;
use App\Model\DTO\Pagable;
use App\Model\Repository\AnneeScolaireRepository;
use App\Model\Repository\InscriptionRepository;
use App\Model\Repository\ClasseRepository;
use App\Model\Repository\StatutRepository;


class InscriptionController{

    private function __construct(){}
    public static function showInscrit(){

    $anneeActive = AnneeScolaireRepository::getAnneeActif();
    $classes = ClasseRepository::getAllClasses();
    $statuts = StatutRepository::getAllStatuts();
    SessionManager::set_session('anneeActive',$anneeActive);
    $actif = $anneeActive->getActif();
    // Debug::dump($actif);

    $filters = new FilterSearch(0,0,'');
    $infoPage = new Pagable(1,2,0);
    

    $requet = Request::createFromGlobals();
    if($requet->isPost()){

        $filters = new FilterSearch(
            (int)$requet->getPost('classe') ?? 0,
            (int)$requet->getPost('statut') ?? 0,
            $requet->getPost('search') ?? ''
            ); 
            // Debug::dd($filters);
            }
        $recup = InscriptionRepository::getAllInscrit($filters,$actif,$infoPage);
        $premier = reset($recup);
        $totalLigne = $premier ? $premier->totalpage : 0 ;
            
        // $totalLigne = count($recup);
        // Debug::dump($totalPage);
             $infoPage = new Pagable(
                 isset($_GET['page']) && (int)$_GET['page'] > 0
                ? (int)$_GET['page']
                : 1,
                2,
                $totalLigne,
        );    
           
            
        $inscrits = InscriptionRepository::getAllInscrit($filters,$actif,$infoPage);
        // Debug::dd($forResetInscrits->totalpage);
        $nbrEleve = count($inscrits);
        
        RenderView::render('listeInscrit',new InscriptionData(
        inscrits: $inscrits,
        classes: $classes,
        statuts: $statuts,
        filters: $filters,
        nbrEleve: $nbrEleve,
        infoPage: $infoPage
    ));

    }
}

