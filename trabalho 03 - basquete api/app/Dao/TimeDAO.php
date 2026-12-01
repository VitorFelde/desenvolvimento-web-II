<?php

namespace App\Dao;

use App\Util\Connection;
use App\Mapper\TimeMapper;
use App\Model\Time;

use \Exception;

class TimeDAO {

    private $conn;
    private $timeMapper;

    public function __construct() {
        $this->conn = Connection::getConnection();
        $this->timeMapper = new TimeMapper();
    }

    public function listar() {
        $sql = 'SELECT * FROM timesNba ORDER BY id';

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll();

        return $this->timeMapper->mapArrayDoBancoArrayDoObjetoVetor($result);
    }

    public function acharPeloId(int $id) {
        $sql = 'SELECT * FROM timesNba WHERE id = :id';

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue("id", $id);
        $stmt->execute();
        $result = $stmt->fetchAll();

        $arrayDoObjeto = $this->timeMapper->mapArrayDoBancoArrayDoObjetoVetor($result);

        if(count($arrayDoObjeto) == 0)
            return null;
        else if(count($arrayDoObjeto) > 1)
            new Exception("Tem mais de um registro com o mesmo ID, favor verificar" . $id);
        else 
            return $arrayDoObjeto[0];
    }

    public function inserir(Time $time) {
        $sql = 'INSERT INTO timesNba (nome, cidade, img, mvp, championships, corPrincipal) VALUES (:nome, :cidade, :img, :mvp, :championships, :corPrincipal)';

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue("nome", $time->getNome());
        $stmt->bindValue("cidade", $time->getCidade());
        $stmt->bindValue("img", $time->getImg());
        $stmt->bindValue("mvp", $time->getMvp());
        $stmt->bindValue("championships", $time->getChampionships());
        $stmt->bindValue("corPrincipal", $time->getCorPrincipal());
        $stmt->execute();

        $id = $this->conn->lastInsertId();
        $time->setId($id);
        return $time;
    }

    public function excluirPeloId(int $id) {
        $sql = 'DELETE FROM timesNba WHERE id = :id';

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue("id", $id);
        $stmt->execute();
    }

}