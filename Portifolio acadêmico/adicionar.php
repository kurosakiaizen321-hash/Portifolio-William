<?php 
    include("criarTabelas.php"); // conexão já pronta no seu conectar.php

    echo "<pre>";
    print_r($_GET);
    echo "</pre>";

    // ----------------------
    // Adicionar Projeto
    // ----------------------
    if(isset($_GET['projeto']) && $_GET['projeto'] == 'projeto')
    {
        if(!isset($_GET['titulo']) || $_GET['titulo'] == ''){
            header("Location: addInfo.php?erro=1"); exit;
        }
        if(!isset($_GET['descricao']) || $_GET['descricao'] == ''){
            header("Location: addInfo.php?erro=1"); exit;
        }
        if(!isset($_GET['link']) || $_GET['link'] == ''){
            header("Location: addInfo.php?erro=1"); exit;
        }

        $nome = $_GET['titulo'];
        $desc = $_GET['descricao'];
        $link = $_GET['link'];

        $sql = "INSERT INTO projetos(nome, descricao, projeto_link) 
                VALUES('$nome', '$desc', '$link')";

        if($conn->query($sql)){
            echo "Projeto adicionado com sucesso!";
            header("Location: addInfo.php");
        } else {
            echo "Erro: " . $conn->error;
        }
    }

    // ----------------------
    // Adicionar Habilidade
    // ----------------------
    if(isset($_GET['habilidade']) && $_GET['habilidade'] == 'habilidade')
    {
        if(!isset($_GET['nome']) || $_GET['nome'] == ''){
            header("Location: addInfo.php?erro=1"); exit;
        }
        if(!isset($_GET['icon']) || $_GET['icon'] == ''){
            header("Location: addInfo.php?erro=1"); exit;
        }
        if(!isset($_GET['descricao']) || $_GET['descricao'] == ''){
            header("Location: addInfo.php?erro=1"); exit;
        }

        $nome = $_GET['nome'];
        $icon = $_GET['icon']; 
        $desc = $_GET['descricao'];

        $sql = "INSERT INTO habilidades(nome, icon_link, descricao) 
                VALUES('$nome', '$icon', '$desc')";

        if($conn->query($sql)){
            echo "Habilidade adicionada com sucesso!";
            header("Location: addInfo.php");
        } else {
            echo "Erro: " . $conn->error;
        }
    }
?>
