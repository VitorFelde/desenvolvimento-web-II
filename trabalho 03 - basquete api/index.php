<?php
//tive que tirar as mensagens de erro, pois meu php está mais atualizado que o framework, dai ficavamostrando deprecated no comeco do listar, inserir e excluiir
/*ini_set('pcre.jit', '0');
ini_set('display_errors', 1);
error_reporting(E_ALL);*/

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

use App\Controller\TimeController;
use Slim\Exception\HttpNotFoundException;

require_once(__DIR__ . '/vendor/autoload.php');

$app = AppFactory::create();
$app->setBasePath("/basquete_api"); 


$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(true, true, true); 

//testando para ver se esta funcionando nosso programa, se esta chegando a requisicao
$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write("Funcionou!");
    return $response;
});


$app->get("/time", TimeController::class . ":listar");
$app->post("/time", TimeController::class . ":inserir");
$app->delete("/time/{id}", TimeController::class . ":excluir");

//se nao encontrar as rotas segue essecaminho
$app->map(['GET', 'POST', 'DELETE'], '/{routes:.+}', function ($request, $response) {
    throw new HttpNotFoundException($request);
});

//requisicao da aplicação para rodar o programa bacana
$app->run();