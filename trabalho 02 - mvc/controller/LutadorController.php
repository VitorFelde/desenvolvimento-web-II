<?php

include_once(__DIR__ . "/../DAO/LutadorDAO.php");
include_once(__DIR__ . "/../model/Lutador.php");
include_once(__DIR__ . "/../model/Categoria.php");
include_once(__DIR__ . "/../model/Estilo.php");

class LutadorController {

    private LutadorDAO $lutadorDAO;

    public function __construct(){
        $this->lutadorDAO = new LutadorDAO();
    }

    public function listar(){
        return $this->lutadorDAO->listar();
    }

    public function inserir(Lutador $lutador){
        $erros = $this->validar($lutador);

        if (empty($erros)) {
            $msgErro = $this->lutadorDAO->inserir($lutador);
            if ($msgErro)
                array_push($erros, $msgErro);
        }

        return $erros;
    }

    public function excluir(int $id){
        return $this->lutadorDAO->excluir($id);
    }

    public function buscarId(int $id): ?Lutador {
        return $this->lutadorDAO->buscarId($id);
    }

    public function editar(Lutador $lutador){
        $erros = $this->validar($lutador);

        if (empty($erros)) {
            $msgErro = $this->lutadorDAO->editar($lutador);
            if ($msgErro)
                array_push($erros, $msgErro);
        }

        return $erros;
    }

    private function validar(Lutador $lutador){
        $erros = array();

        if (empty($lutador->getNome()))
            array_push($erros, "O nome é obrigatório");

        if (empty($lutador->getApelido()))
            array_push($erros, "O apelido é obrigatório");

        if (empty($lutador->getTitulo()))
            array_push($erros, "O campo de titulo é obrigatório");

        if (empty($lutador->getCategoria()->getIdCategoria()))
            array_push($erros, "A categoria é obrigatória");

        if (empty($lutador->getEstilo()->getIdEstilo()))
            array_push($erros, "O estilo de luta é obrigatório");

        if (empty($lutador->getPeso()))
            array_push($erros, "É necessário escrever o peso do lutador");

        if ($lutador->getPeso() < 50)
            array_push($erros, "Lutador não pode ter menos de 50kg");
  
        if ($lutador->getCategoria()->getIdCategoria() == 1 && ($lutador->getPeso() < 50 || $lutador->getPeso() > 55))
            array_push($erros, "50 a 55 Kilos é da categoria peso-mosca, revise os dados");
        
        if ($lutador->getCategoria()->getIdCategoria() == 2 && ($lutador->getPeso() < 66 || $lutador->getPeso() > 72))
            array_push($erros, "66 a 72 Kilos é da categoria peso-leve, revise os dados");
        
        if ($lutador->getCategoria()->getIdCategoria() == 3 && ($lutador->getPeso() < 72 || $lutador->getPeso() > 87))
            array_push($erros, "72 a 87 Kilos é da categoria peso-meio-pesado, revise os dados");
        
        if ($lutador->getCategoria()->getIdCategoria() == 4 && ($lutador->getPeso() < 87 || $lutador->getPeso() > 120))
            array_push($erros, "87 a 120 Kilos é da categoria peso-pesado, revise os dados");
        
        
        return $erros;
    }
}
