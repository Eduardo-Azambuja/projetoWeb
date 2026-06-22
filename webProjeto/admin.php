<?php
session_start();
require_once 'src/conexao-bd.php';
require_once 'src/Repositorio/usuarioRepositorio.php';

// Verifica se o usuário está autenticado (opcional - remova se não quiser autenticação)
// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php');
//     exit;
// }

$usuarioRepositorio = new UsuarioRepositorio($pdo);
$usuarios = $usuarioRepositorio->listarTodos();
$message = '';
$messageType = '';

// Processa exclusão de usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $usuarioId = (int) $_POST['usuario_id'] ?? null;
    if ($usuarioId) {
        try {
            $usuarioRepositorio->deletar($usuarioId);
            $message = 'Usuário excluído com sucesso.';
            $messageType = 'success';
            // Recarrega a lista
            $usuarios = $usuarioRepositorio->listarTodos();
        } catch (Exception $e) {
            $message = 'Erro ao excluir usuário: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES);
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <style>
        body { 
            font-family: Arial, sans-serif; margin: 20px; 
        }
        .admin-container { 
            max-width: 1200px; 
            margin: auto; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 16px; 
        }
        th, td { 
            border: 1px solid #ccc; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background: #f4f4f4; 
            font-weight: bold; 
        }
        .actions form { 
            display: inline; 
        }
        .success { 
            color: #080; 
            margin-bottom: 16px; 
            padding: 10px; 
            background: #efe; 
            border: 1px solid #0c0; 
            border-radius: 4px; 
        }
        .error { 
            color: #c00; 
            margin-bottom: 16px; 
            padding: 10px; 
            background: #fee; 
            border: 1px solid #f00; 
            border-radius: 4px; 
        }
        button { 
            padding: 6px 12px; 
            margin: 2px; 
            cursor: pointer; 
        }
        .btn-editar { 
            background: #0073e6; 
            color: #fff; 
            border: none; 
            border-radius: 4px; 
        }
        .btn-excluir { 
            background: #c00; 
            color: #fff; 
            border: none; 
            border-radius: 4px; 
        }
        nav a { 
            margin-right: 12px; 
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>Painel Administrativo</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="lista-usuarios.php">Lista de Usuários</a>
            <a href="cadastro-usuario.php">Cadastrar Novo</a>
            <?php if (isset($_SESSION['user_id'])) : ?>
                <a href="logout.php">Sair</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>

        <?php if ($message) : ?>
            <div class="<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h2>Gerenciamento de Usuários</h2>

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
                            <a href="editar-usuario.php?id=<?php echo $usuario->getId(); ?>">
                                <button class="btn-editar">Editar</button>
                            </a>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="usuario_id" value="<?php echo $usuario->getId(); ?>">
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($usuarios)) : ?>
            <p><em>Nenhum usuário cadastrado.</em></p>
        <?php endif; ?>
    </div>
</body>
</html>
