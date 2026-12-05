<?php
//localhost/restaurantelegal/api/bebidas/getall.php

//Configurações de cabeçalho para permitir solicitações de qualquer origem e definir o tipo de conteúdo como JSON.
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../Config/Database.php'; //Inclui o arquivo de configuração do banco de dados.
require_once '../../DAO/BebidaDAO.php'; //Inclui o arquivo que contém a classe BebidaDAO.

use RestauranteLegal\Config\Database; //Importa a classe Database do namespace RestauranteLegal\Config.
use RestauranteLegal\DAO\BebidaDAO; //Importa a classe BebidaDAO do namespace RestauranteLegal\DAO.

//Instancia um novo objeto Database e obtém a conexão com o banco de dados.
$database = new Database();
$db = $database->conectar();

//Instancia um novo objeto BebidaDAO, passando a conexão com o banco de dados.
$bebidaDAO = new BebidaDAO($db);

try{ //Inicia um bloco try para capturar exceções que possam ocorrer durante a execução do código.
    $stmt = $bebidaDAO->getall(); //Chama o método getall() para buscar todas as bebidas.
    $num = $stmt->rowCount(); //Obtém o número de registros retornados.

    //Verifica se mais de 0 registros foram encontrados.
    if($num > 0){
        $bebida_arr = array(); //Cria um array para armazenar as bebidas.

        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){ //Percorre os resultados da consulta.
            $bebida_item = array(
                "idBebida" => $row['idBebida'], //Cria um array associativo para cada bebida, mapeando os campos do banco de dados para chaves legíveis.
                "nomeBebida" => $row['nomeBebida'], //Nome da bebida
                "volume" => $row['volume'], //Volume da bebida
                "alcoolico" => $row['alcoolico'], //Indica se a bebida é alcoólica (1) ou não (0)
                "preco" => $row['preco'] //Preço da bebida
            );

            array_push($bebida_arr, $bebida_item); //Adiciona cada bebida ao array.
        }

        http_response_code(200); //Define o código de resposta HTTP como 200 (OK).
        echo json_encode($bebida_arr); //Retorna os dados das bebidas em formato JSON.
    } else {
        http_response_code(404); //Define o código de resposta HTTP como 404 (Not Found).
        echo json_encode(array("Mensagem" => "Nenhuma bebida encontrada.")); //Mensagem de erro caso não haja bebidas.
    }
} catch(PDOException $e){ //Captura exceções relacionadas ao banco de dados.
    echo json_encode(array("Erro de Banco de Dados: " => $e->getMessage())); //Retorna a mensagem de erro em formato JSON.
} catch(Throwable $e){ //Captura qualquer outra exceção que possa ocorrer.
    echo json_encode(array("Erro: " => $e->getMessage())); //Retorna a mensagem de erro em formato JSON.
}
?>
