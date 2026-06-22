<?php
session_start();
require_once 'src/conexao-bd.php';
require_once 'src/Repositorio/usuarioRepositorio.php';
require_once 'src/Modelo/perfil.php';

$usuarioRepositorio = new UsuarioRepositorio($pdo);
$userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : (isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($userId === null) {
    header('Location: login.php');
    exit;
}

$usuario = $usuarioRepositorio->buscarPorId($userId);
if ($usuario === null) {
    header('Location: lista-usuarios.php');
    exit;
}

$errors = [];
$nome = $usuario->getNome();
$email = $usuario->getEmail();
$perfilNome = $usuario->getPerfil()?->getNome() ?? '';
$perfilDescricao = $usuario->getPerfil()?->getDescricao() ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $perfilNome = trim($_POST['perfil_nome'] ?? '');
    $perfilDescricao = trim($_POST['perfil_descricao'] ?? '');

    if ($nome === '') {
        $errors[] = 'O nome é obrigatório.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Digite um e-mail válido.';
    }

    if (empty($errors)) {
        $usuario->setNome($nome);
        $usuario->setEmail($email);
        if ($senha !== '') {
            $usuario->setSenha(password_hash($senha, PASSWORD_DEFAULT));
        }

        $perfil = $usuario->getPerfil();
        if ($perfil === null && ($perfilNome !== '' || $perfilDescricao !== '')) {
            if ($perfilNome === '') {
                $errors[] = 'O nome do perfil é obrigatório quando o perfil é informado.';
            } else {
                $perfil = new Perfil(null, $perfilNome, $perfilDescricao ?: null);
                $usuario->setPerfil($perfil);
            }
        } elseif ($perfil !== null) {
            $perfil = new Perfil($perfil->getId(), $perfilNome ?: $perfil->getNome(), $perfilDescricao ?: $perfil->getDescricao());
            $usuario->setPerfil($perfil);
        }

        $usuarioRepositorio->atualizar($usuario);

        header('Location: lista-usuarios.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 620px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .input-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 4px; }
        button { padding: 10px 16px; border: none; border-radius: 4px; background: #0073e6; color: #fff; cursor: pointer; }
        .errors { margin-bottom: 16px; color: #a00; }
        nav a { margin-right: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Usuário</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="lista-usuarios.php">Lista de Usuários</a>
            <a href="logout.php">Sair</a>
        </nav>

        <?php if (!empty($errors)) : ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nome, ENT_QUOTES); ?>" required>
            </div>
            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES); ?>" required>
            </div>
            <div class="input-group">
                <label for="senha">Nova senha (deixe em branco para manter a atual)</label>
                <input type="password" id="senha" name="senha">
            </div>
            <fieldset>
                <legend>Dados do Perfil</legend>
                    <div class="input-group">
                    <label for="perfil_nome">Nome do perfil</label>
                    <input type="text" id="perfil_nome" name="perfil_nome" value="<?php echo htmlspecialchars($perfilNome, ENT_QUOTES); ?>">
                </div>
                <div class="input-group">
                    <label for="perfil_descricao">Descrição do perfil</label>
                    <textarea id="perfil_descricao" name="perfil_descricao" rows="4"><?php echo htmlspecialchars($perfilDescricao, ENT_QUOTES); ?></textarea>
                </div>
            </fieldset>
            <button type="submit">Salvar alterações</button>
        </form>
    </div>
</body>
</html>
