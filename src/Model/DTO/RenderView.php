<?php

namespace App\Model\DTO;

class RenderView{

    private function __construct(){}

    public static function render(
        string $file,
        ?object $data = null
    ){
        $chemin = dirname(__DIR__,2)."/View/$file.html.php";

        if(!file_exists($chemin)){

        throw new \InvalidArgumentException("La vue n'existe pas.");            
        }
        require_once $chemin;
    }
}
