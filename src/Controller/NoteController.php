<?php

namespace App\Controller;

use App\Core\Debug;
use App\Core\SessionManager;
use App\Core\Validator;
use App\Model\DTO\RenderView;
use App\Model\DTO\NoteData;
use App\Http\Request;
use App\Model\Repository\UtilisateurRepository;

class AuthController{
    private function __construct(){}

    public static function saveNote(){

    RenderView::render('note',new NoteData(
        []
        ));

    }

}
