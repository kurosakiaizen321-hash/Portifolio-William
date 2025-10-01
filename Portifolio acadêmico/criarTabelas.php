<?php 
    $host = "localhost";
    $user = "root";
    $senha = "";
    $db = "portifolio_william";

    // Conecta no MySQL (sem escolher banco ainda)
    $conn = new mysqli($host, $user, $senha);

    if($conn->connect_error) {
        die("Falha na conexão: " . $conn->connect_error);
    } else {
        echo "Conectado com sucesso!<br>";
    }

    // Cria o banco caso não exista
    $sql = "CREATE DATABASE IF NOT EXISTS $db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if($conn->query($sql) === TRUE){
        echo "Banco verificado/criado com sucesso!<br>";
    } else {
        echo "Erro ao criar banco: " . $conn->error;
    }

    // Seleciona o banco
    $conn->select_db($db);
    $conn->set_charset("utf8mb4");


    // Cria tabela habilidades
    $sql = "CREATE TABLE IF NOT EXISTS habilidades (
        id_habilidades INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        nome VARCHAR(50) NOT NULL,
        descricao text not null,
        icon_link TEXT NOT NULL
    )";
    $conn->query($sql);

    // Cria tabela projetos
    $sql = "CREATE TABLE IF NOT EXISTS projetos (
        id_projetos INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        nome VARCHAR(100) NOT NULL,
        descricao TEXT NOT NULL,
        projeto_link TEXT NOT NULL
    )";
    $conn->query($sql);

    echo "Tabelas verificadas/criadas com sucesso!";
?>
