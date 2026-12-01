<?php

namespace App\Service;

use App\Model\Time;
//vamos uasar esse time service para garantir que o usuario nao vai fazer cagada e tentar enviar o forms vazio
class TimeService {

    public function validar(Time $time) {
        if(! $time->getNome())
            return "O campo nome é obrigatório.";
            
        if(! $time->getCidade())
            return "O campo cidade é obrigatório.";
        
        if(! $time->getImg())
            return "O campo imagem é obrigatório.";

        if (! $time->getMvp())
            return "O campo MVP do time é obrigatório";
        
        if (! $time->getChampionships())
            return "O campo quantidade de campeonatos vencidos é obrigatório";
        
        if (! $time->getCorPrincipal())
            return "O campo cor principal do time é obrigatório";
        
        return null;
    }
    
}