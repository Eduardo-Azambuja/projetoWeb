<?php
session_start();
require_once 'src/conexao-bd.php';
require_once 'src/Modelo/usuario.php';
require_once 'src/Modelo/perfil.php';
require_once 'src/Repositorio/usuarioRepositorio.php';

$usuarioRepositorio = new UsuarioRepositorio($pdo);
$errors = [];
$nome = '';
$email = '';
$perfilNome = '';
$perfilDescricao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $perfilNome = trim($_POST['perfil_nome'] ?? '');
    $perfilDescricao = trim($_POST['perfil_descricao'] ?? '');

    if ($nome === '') {
        $errors[] = 'O nome é obrigatório.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Digite um e-mail válido.';
    }

    if ($senha === '') {
        $errors[] = 'A senha é obrigatória.';
    }

    if (empty($errors)) {
        $perfil = null;
        if ($perfilNome !== '' || $perfilDescricao !== '') {
            if ($perfilNome === '') {
                $errors[] = 'O nome do perfil é obrigatório quando o perfil é informado.';
            } else {
                $perfil = new Perfil(null, $perfilNome, $perfilDescricao ?: null);
            }
        }

        $usuario = new Usuario(
            null,
            $nome,
            $email,
            password_hash($senha, PASSWORD_DEFAULT),
            $perfil
        );

        $usuarioRepositorio->salvar($usuario);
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
    <title>Cadastrar Usuário</title>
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
        <h1>Cadastro de Usuário</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="lista-usuarios.php">Lista de Usuários</a>
            <a href="login.php">Login</a>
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
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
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
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>
</html>
