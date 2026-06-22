<?php

require_once 'src/conexao-bd.php';
require_once 'src/Repositorio/usuarioRepositorio.php';

$usuarioRepositorio = new UsuarioRepositorio($pdo);
$usuarios = $usuarioRepositorio->listarTodos();

// $sql = 'SELECT * FROM perfis';
// $statement = $pdo->query($sql);
// $perfis = $statement->fetchAll();
// while ($perfis = $statement->fetch(PDO::FETCH_ASSOC)) {
//     var_dump($perfis);
// }
// exit();






    // $perfis = [
    //     [
    //         'nome' => 'João Guilherme',
    //         'descricao' => 'Desenvolvedor web apaixonado por tecnologia e inovação.',
    //         'foto' => 'joao.jpg'
    //     ],
    //     [
    //         'nome' => 'Pedro Lima',
    //         'descricao' => 'Designer gráfico com experiência em criação de interfaces.',
    //         'foto' => 'pedro.jpg'
    //     ],
    //     [
    //         'nome' => 'Ana Silva',
    //         'descricao' => 'Especialista em marketing digital e estratégias de SEO.',
    //         'foto' => 'ana.jpg'
    //     ],
    //     [
    //         'nome' => 'Maria Souza',
    //         'descricao' => 'Gerente de projetos com foco em metodologias ágeis.',
    //         'foto' => 'maria.jpg'
    //     ],
    //     [
    //         'nome' => 'Carlos Oliveira',
    //         'descricao' => 'Analista de dados com expertise em visualização de informações.',
    //         'foto' => 'carlos.jpg'
    //     ],
    //     [
    //         'nome' => 'Fernanda Costa',
    //         'descricao' => 'Especialista em segurança cibernética e proteção de dados.',
    //         'foto' => 'fernanda.jpg'
    //     ]
    // ]
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>

<body>


    <header class="header-container">

        <h1>Projeto WebIII</h1>
        <p>Pagina Inicial</p>

        <nav class="nav-container">
            <ul>
                <li><a href="lista-usuarios.php">Lista de Usuários</a></li>
                <li><a href="cadastro-usuario.php">Cadastrar</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="editar-usuario.php">Editar Usuário</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">
        <h2>Usuários Cadastrados</h2>

        <div class="profiles-container">
            <?php foreach ($usuarios as $usuario) : ?>
                <div class="profile-card">
                    <h3><?php echo htmlspecialchars($usuario->getNome(), ENT_QUOTES); ?></h3>
                    <p>E-mail: <?php echo htmlspecialchars($usuario->getEmail(), ENT_QUOTES); ?></p>
                    <?php if ($usuario->getPerfil()): ?>
                        <p>Perfil: <?php echo htmlspecialchars($usuario->getPerfil()->getNome(), ENT_QUOTES); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($usuario->getPerfil()->getDescricao() ?? '', ENT_QUOTES)); ?></p>
                    <?php else: ?>
                        <p><em>Sem perfil cadastrado</em></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <!-- <div>
            <nav>
                <ul>
                    <li><a href="profile1.html">
                            <h3>Usuário</h3>
                            <p>João Guilherme</p>
                        </a>
                    </li>
                    <li><a href="profile2.html">
                            <h3>Usuário</h3>
                            <p>Pedro Lima</p>
                        </a>
                    </li>
                    <li><a href="profile3.html">
                            <h3>Usuário</h3>
                            <p>Ana Silva</p>
                        </a>
                    </li>
                    <li><a href="profile4.html">
                            <h3>Usuário</h3>
                            <p>Maria Souza</p>
                        </a>
                    </li>
                    <li><a href="profile5.html">
                            <h3>Usuário</h3>
                            <p>Carlos Oliveira</p>
                        </a>
                    </li>
                    <li><a href="profile6.html">
                            <h3>Usuário</h3>
                            <p>Fernanda Costa</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div> -->


    </main>

    <footer class="footer-container">
        <p>&copy; 2024 Projeto WebIII. Todos os direitos reservados.</p>
    </footer>
</body>

</html>