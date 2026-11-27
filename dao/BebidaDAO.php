<?php
namespace RestauranteLegal\DAO;

use PDO;

class BebidaDAO { //Implementação da classe BebidaDAO

    private PDO $db;
    private string $tabela = "bebida"; //Nome da tabela no banco de dados
    
    public function __construct(PDO $conexao) {
        $this->db = $conexao;
    }

    //Metodo da API
    public function getall() {
        $query = "SELECT idBebida, nomeBebida, volume, alcoolico, preco FROM " . $this->tabela; //Monta a query SQL para selecionar todas as bebidas da tabela.

        $stmt = $this->db->prepare($query); //Prepara a query para execução, protegendo contra SQL Injection.
        //SQL Injection é um ataque em que alguém insere comandos SQL maliciosos em campos de entrada de uma aplicação para manipular o banco de dados, podendo roubar, alterar ou apagar informações.

        $stmt->execute(); //Executa a query preparada no banco de dados.

        return $stmt; //Retorna o objeto PDOStatement que contém os resultados da consulta, permitindo que o chamador percorra os resultados.
    }

}
?>