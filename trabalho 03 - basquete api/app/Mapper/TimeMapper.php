<?php

namespace App\Mapper;

use App\Model\Time;

class TimeMapper {

    public function mapArrayDoBancoArrayDoObjetoVetor($array) {
        $arrayDoObjetoLegal = array();

        foreach($array as $registro) {
            $timeObj = $this->mapDoBancoParaObjetoLegal($registro);
            array_push($arrayDoObjetoLegal, $timeObj); 
        }

        return $arrayDoObjetoLegal;
    }

    public function mapDoBancoParaObjetoLegal($registroTopDoBanco) {
        $objetoDeTime = new Time();
        if(isset($registroTopDoBanco['id'])) 
            $objetoDeTime->setId($registroTopDoBanco['id']);
        
        if(isset($registroTopDoBanco['nome']))
            $objetoDeTime->setNome($registroTopDoBanco['nome']);

        if(isset($registroTopDoBanco['cidade']))
            $objetoDeTime->setCidade($registroTopDoBanco['cidade']);
        
        if(isset($registroTopDoBanco['img']))
            $objetoDeTime->setImg($registroTopDoBanco['img']);
        
        if (isset ($registroTopDoBanco['mvp']))
            $objetoDeTime->setMvp($registroTopDoBanco['mvp']);
        
        if (isset ($registroTopDoBanco['championships']))
            $objetoDeTime->setChampionships($registroTopDoBanco['championships']);
        
        if (isset ($registroTopDoBanco['corPrincipal']))
            $objetoDeTime->setCorPrincipal($registroTopDoBanco['corPrincipal']);
        
        return $objetoDeTime;
    }

    public function mapJsonParaObjeto($registroEmJson) {
        return $this->mapDoBancoParaObjetoLegal($registroEmJson);
    }

}