<?php 
    include('criarTabelas.php');

    $sql = "SELECT * FROM habilidades";
    $result = $conn->query($sql);

    $habilidades = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $habilidades[] = $row;
        }
    }

    $sql = "SELECT * FROM projetos";
        $result = $conn->query($sql);

        $projetos = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $projetos[] = $row;
        }
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portifólio acadêmico - William Alexsander</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="styleRainan.css">
</head>

<body>

    <header class="d-flex flex-wrap justify-content-center align-items-center p-3 border-bottom border-dark fixed-top">

        <!--Iconce-->
        <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
            <span class="fs-4 text-light">William Alexsander</span>
        </a>

        <ul class="nav nav-pills">
            <li class="nav-item"><a href="#Sobre" class="nav-link text-white">Sobre</a></li>
            <li class="nav-item"><a href="#Habilidades" class="nav-link text-white">Habilidades</a></li>
            <li class="nav-item"><a href="#Experiência" class="nav-link text-white">Experiência</a></li>
            <li class="nav-item"><a href="#Projetos" class="nav-link text-white">Projetos</a></li>
            <li class="nav-item"><a href="#Contato" class="nav-link text-white">Contato</a></li>
        </ul>
    </header>

    <br><br><br>
    <section class="hero" id="sobre">
        <div class="container">
            <h1 class="display-4">Olá, eu sou <strong>William Alexsander</strong></h1>
            <p class="lead">Estudante de Desenvolvimento de Sistemas na ETEC João Gomes de Araújo</p>
            <a href="#contato" class="btn btn-light btn-lg mt-3">Entre em contato</a>
        </div>
    </section>


    <div class="container">

        <br>
        <div class="container my-5" id="Habilidades">
        
            <div class="container my-5" id="Habilidades">
                <h2 class="text-center mb-5">Sobre mim</h2>
            
                <div class="row justify-content-center align-items-center p-4">
                    <!-- Imagem de perfil -->
                    <div class="col-md-4 text-center">
                        <img src="imgs/william.png" alt="Foto de Rainan Gabriel" class="img-fluid rounded-4 shadow" style="width: 300px;">
                    </div>
            
                    <!-- Texto -->
                    <div class="col-md-8">
                        <p class="text-muted fs-5">
                            Sou <strong>William Alexsander de Sousa Silva</strong>, estudante de Desenvolvimento de Sistemas, apaixonado por tecnologia e programação. Tenho experiência em linguagens como <strong>C++, PHP e JavaScript</strong>, além de habilidades no desenvolvimento de sistemas web, aplicações gráficas e automação com Arduino. Gosto de aprender coisas novas, principalmente na área de tecnologia, e busco sempre aplicar meus conhecimentos em projetos práticos.
                        </p>
                        <p class="text-muted fs-5">
                            Atualmente, estou me aprofundando no desenvolvimento de sistemas embarcados, criação de dashboards com Power BI e programação mobile com Kodular. Meu objetivo é atuar profissionalmente na área de desenvolvimento de sistemas, seja para web ou embarcados, contribuindo com soluções criativas e eficientes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <br>

        <hr>

        <!--Habilidades-->
        <h2 class="text-center mb-1">Habilidades</h2><br><br><br>
        <div class="row mx-5 text-center px-1" id="Habilidades">

        <?php 
            // Query
            $sql = "SELECT * FROM habilidades";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $count = 0;

                while ($row = $result->fetch_assoc()) {
                    // Abrir nova row a cada 4 itens
                    if ($count % 4 == 0) {
                        echo '<div class="row mx-5 text-center px-1 mb-3">';
                    }

                    echo '
                        <div class="col-md-3 mb-3">
                            <i class="fa-solid ' . htmlspecialchars($row["icon_link"]) . ' fa-2x text-primary"></i>
                            <h5 class="mt-2">' . htmlspecialchars($row["nome"]) . '</h5>
                            <p>' . htmlspecialchars($row["descricao"]) . '</p>
                        </div>
                    ';

                    $count++;

                    // Fechar a row quando tiver 4 itens
                    if ($count % 4 == 0) {
                        echo '</div>';
                    }
                }

                // Se não fechou a última row, fecha aqui
                if ($count % 4 != 0) {
                    echo '</div>';
                }
            } else {
                echo "<p class='text-center'>Nenhuma habilidade cadastrada.</p>";
            }
        ?>

           <!-- <div class="col-md-3">

                <i class="fa-solid fa-computer fa-2x text-primary"></i>
                <h5 class="mt-2">Programação</h5>
                <p>C++, PHP, ECMAScript</p>

            </div>
            <div class="col-md-3 mb-3">

                <i class="fa-solid fa-code fa-2x text-primary"></i>
                <h5 class="mt-2">Web Development</h5>
                <p>HTML, CSS, JavaScript, Bootstrap e PHP</p>

            </div>
            <div class="col-md-3 mb-3">

                <i class="fa-solid fa-database fa-2x text-primary"></i>
                <h5 class="mt-2">Banco de dados</h5>
                <p>MySQL, MariaDB, Firebase Database</p>

            </div>
            <div class="col-md-3 mb-3">

                <i class="fa-solid fa-chart-line fa-2x text-primary"></i>
                <h5 class="mt-2">Análise de dados</h5>
                <p>Criação de Dashboards com PowerBI</p>

            </div>
        </div><br>
        <div class="row mx-5 text-center px-1" id="Habilidades">

            <div class="col-md-3">

                <i class="fa-solid fa-desktop fa-2x text-primary"></i>
                <h5 class="mt-2">Interface gráficas</h5>
                <p>Criação de aplicações com NetBeans e Qt Creator 5</p>

            </div>
            <div class="col-md-3">

                <i class="fa-solid fa-terminal fa-2x text-primary"></i>
                <h5 class="mt-2">Linux</h5>
                <p>Utilização de linha de comando e administração básica</p>

            </div>
            <div class="col-md-3">

                <i class="fa-solid fa-mobile-screen fa-2x text-primary"></i>
                <h5 class="mt-2">Desenvolvimento Mobile</h5>
                <p>Criação de aplicativos de celular com Kodular</p>

            </div>
            <div class="col-md-3">

                <i class="fa-solid fa-brain fa-2x text-primary"></i>
                <h5 class="mt-2">Lógica de Programação</h5>
                <p>>Resolução de problemas com foco em eficiência e clareza</p>

            </div>-->

        </div>

        <!--Experiencia-->
        <br>
        <hr>
        <br>

        <h2 class="text-center mb-4">Projetos</h2>
        <?php 
            $sql = "SELECT * FROM projetos";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $count = 0;
                echo '<div class="row my-1" id="Projetos">';
                echo '<h2 class="text-center mb-4">Projetos</h2>';
            
                while ($row = $result->fetch_assoc()) {
                    // Abrir nova row a cada 3 itens
                    if ($count % 3 == 0 && $count != 0) {
                        echo '</div><br><div class="row my-1" id="Projetos">';
                    }
            
                    echo '
                        <div class="col-4 mb-3">
                            <div class="card card-custom shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">' . htmlspecialchars($row["nome"]) . '</h5>
                                    <p class="card-text">' . htmlspecialchars($row["descricao"]) . '</p>
                                    <a href="' . htmlspecialchars($row["projeto_link"]) . '" target="_blank" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                                </div>
                            </div>
                        </div>
                    ';
            
                    $count++;
                }
            
                echo '</div>'; // fecha última row
            } else {
                echo "<p class='text-center'>Nenhum projeto cadastrado ainda.</p>";
            }
            
            $conn->close();
        ?>
        <!--<div class="row my-1" id="Projetos">

            <div class="col-4">
                <div class="card card-custom shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">TaskPro</h5>
                        <p class="card-text">Aplicativo mobile para gerenciamento de Estoques de maneira simples</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="card card-custom shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Adota Pet</h5>
                        <p class="card-text">Aplicativo mobile que auxilia no gerenciamento e adoção de pets</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="card card-custom shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Cade o Podrão?</h5>
                        <p class="card-text">Aplicativo mobile que auxilia o usuário a localizar carrinhos de lanches
                            próximos</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                    </div>
                </div>
            </div>

        </div><br>

        
        <div class="row my-1" id="Projetos">

            <div class="col-4">
                <div class="card card-custom shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">HelpDesk</h5>
                        <p class="card-text">Site com PHP que auxilia a comunicação entre clientes e técnicos</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="card card-custom shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Spotify - Cópia</h5>
                        <p class="card-text">Site que simula a interface do Spotify, com algumas músicas já incluidas
                        </p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="card card-custom shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">CheckPanel</h5>
                        <p class="card-text">Sistema de gerenciamento e manutenção de painéis elétricos</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver projeto</a>
                    </div>
                </div>
            </div>

        </div><br><br>-->

        <hr>


        <div class="row" id="Contato">
            <h2 class="section-title text-center">Contato</h2>
            <form method="post" action="processar.php" class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="col-12">
                    <label for="mensagem" class="form-label">Assunto</label>
                    <input type="text" class="form-control" id="assunto" name="assunto" required></input>
                    <div class="col-12">
                        <label for="mensagem" class="form-label">Mensagem</label>
                        <textarea class="form-control" id="mensagem" rows="4" name="mensagem" required></textarea>
                    </div><br>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary" name="william">Enviar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <br>
    <footer class="bg-dark text-white py-4 w-100">
        <div class="container text-center">
            <p class="mb-2">&copy; 2025 William Alexsander. Todos os direitos reservados.</p>
            <p class="mb-0">
                <a href="#" class="text-white me-3" aria-label="GitHub"><i class="fab fa-github fa-lg"></i></a>
                <a href="#" class="text-white me-3" aria-label="LinkedIn"><i class="fab fa-linkedin fa-lg"></i></a>
                <a href="#" class="text-white" aria-label="Email"><i class="fas fa-envelope fa-lg"></i></a>
            </p>
        </div>
    </footer>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 1) {
        echo "<script>alert('Email enviado com sucesso!')</script>";
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
        crossorigin="anonymous"></script>
</body>

</html>