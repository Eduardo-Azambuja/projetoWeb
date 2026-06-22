<?php
session_start();
require_once 'src/conexao-bd.php';
require_once 'src/Repositorio/usuarioRepositorio.php';

$usuarioRepositorio = new UsuarioRepositorio($pdo);
$usuarios = $usuarioRepositorio->listarTodos();
$usuarioLogado = null;
if (isset($_SESSION['user_id'])) {
    $usuarioLogado = $usuarioRepositorio->buscarPorId((int) $_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .actions a { margin-right: 8px; color: #0073e6; text-decoration: none; }
        nav a { margin-right: 12px; }
    </style>
</head>
<body>
    <h1>Usuários Cadastrados</h1>
    <nav>
        <a href="index.php">Início</a>
        <a href="cadastro-usuario.php">Cadastrar novo usuário</a>
        <a href="login.php">Login</a>
        <?php if ($usuarioLogado) : ?>
            <a href="editar-usuario.php">Editar meu perfil</a>
            <a href="logout.php">Sair</a>
        <?php endif; ?>
    </nav>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Perfil</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario) : ?>
                <tr>
                    <td><?php echo $usuario->getId(); ?></td>
                    <td><?php echo htmlspecialchars($usuario->getNome(), ENT_QUOTES); ?></td>
                    <td><?php echo htmlspecialchars($usuario->getEmail(), ENT_QUOTES); ?></td>
                    <td><?php echo htmlspecialchars($usuario->getPerfil()?->getNome() ?? '-', ENT_QUOTES); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($usuario->getPerfil()?->getDescricao() ?? '-', ENT_QUOTES)); ?></td>
                    <td class="actions">
                        <a href="editar-usuario.php?id=<?php echo $usuario->getId(); ?>">Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
