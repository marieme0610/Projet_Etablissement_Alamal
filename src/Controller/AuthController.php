<?php

namespace App\Controller;

use App\Core\Debug;
use App\Core\SessionManager;
use App\Core\Validator;
use App\Model\DTO\RenderView;
use App\Model\DTO\UserConnect;
use App\Model\DTO\LoginData;
use App\Http\Request;
use App\Model\Repository\UtilisateurRepository;

class AuthController{
    private function __construct(){}
    public static function login(){
        $errors = [];
        $request = Request::createFromGlobals();
        if($request->isPost()){
            
            $infos = [
                'email'=>$request->getPost('email',''),
                'password'=>$request->getPost('password','')
                ];
                // foreach ($infos as $key => $info) {
                    //     Validator::required($info,$key,$errors);
                    // }
                    array_walk($infos, function(string $info, string $key) use (&$errors){
                        Validator::required($info,$key,$errors);
                        });
                        
                        if(!empty($errors)){
                            SessionManager::set_session('errors', $errors);
                            SessionManager::set_session('old', $request->allPost());
                            // Debug::dd($errors);

            // Debug::dd($_SESSION);
                
                header("Location:".WEB_ROUTE);
                exit;
            }

            $email = $infos['email'];
            $resultat = UtilisateurRepository::findUserByEmail($email);
            if($resultat == null){
                $errors['Identifiant'] =  'Identifiant incorrect';
                SessionManager::set_session('errors', $errors);
                header("Location:".WEB_ROUTE);
                exit;
            }
            // Debug::dd($resultat);
            if(!empty($resultat) && $resultat->getMotDePasse() == $infos['password']){
                    SessionManager::set_session('userConnect',$resultat);
                    header("Location:" .WEB_ROUTE."/listInscrit");
                    exit;
            }
  // Debug::dd($required);

        }
    RenderView::render('login',new LoginData());
    
    }
}
