<?php

namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use App\Dao\TimeDAO;
use App\Mapper\TimeMapper;
use App\Service\TimeService;
use App\Util\MensagemErro;

use \PDOException;

class TimeController {

	private TimeDAO $timeDAO;
	private TimeMapper $timeMapper;
	private TimeService $timeService;

	public function __construct() {
		$this->timeDAO = new TimeDAO();
		$this->timeMapper = new TimeMapper();
		$this->timeService = new TimeService();
	}

	public function listar(Request $request, Response $response, $args ){
		$times = $this->timeDAO->listar();
		$json = json_encode($times, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);


		$response->getBody()->write($json);
		return $response->withHeader("Content-Type", "application/json")->withStatus(200);
	}

	public function inserir(Request $request, Response $response, $args ){
		$timeArrayTop = $request->getParsedBody();
		$time = $this->timeMapper->mapJsonParaObjeto($timeArrayTop);

		$erro = $this->timeService->validar($time);
		if (!$erro) {
			try {
				$time = $this->timeDAO->inserir($time);
				$response->getBody()->write(json_encode($time, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));

				return $response->withHeader("Content-Type", "application/json")->withStatus(201);
			} catch(PDOException $e) {
				$jsonErro = MensagemErro::getJSONErro(
					"Erro ao inserir um time da NBA", $e->getMessage(), 500);
					
					$response->getBody()->write($jsonErro);

					return $response->withHeader("Content-Type", "application/json")->withStatus(500);
			}
		} else {
			$erroJson = MensagemErro::getJSONErro($erro, "", 400);
			$response->getBody()->write($erroJson);
			
			return $response->withHeader("Content-Type", "application/json")->withStatus(400);

		}
	
		$response->getBody()->write(print_r($time, true));
		return $response;
	}

	public function excluir(Request $request, Response $response, $args){
		$id = $args["id"];

		$time = $this->timeDAO->acharPeloId($id);

		if ($time) {
			try {
				$excluir = $this->timeDAO->excluirPeloId($id);
				return $response->withHeader("Content-Type", "application/json")->withStatus(200);
			} catch(PDOException $e) {
				$jsonErro = MensagemErro::getJSONErro(
					"Erro ao excluir um time da NBA", $e->getMessage(), 500);
				$response->getBody()->write($jsonErro);

				return $response->withHeader("Content-Type", "application/json")->withStatus(404);
			}

		} else {
			return $response->withStatus(404);
		}
	}

	

}