<?php
session_start();
require_once 'src/conexao-bd.php';
require_once 'src/Repositorio/usuarioRepositorio.php';

$usuarioRepositorio = new UsuarioRepositorio($pdo);
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $error = 'Preencha e-mail e senha.';
    } else {
        $usuario = $usuarioRepositorio->buscarPorEmail($email);
        if ($usuario && (password_verify($senha, $usuario->getSenha()) || $usuario->getSenha() === $senha)) {
            $_SESSION['user_id'] = $usuario->getId();
            header('Location: index.php');
            exit;
        }

        $error = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 420px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .input-group { margin-bottom: 14px; }
        input { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 4px; }
        button { padding: 10px 16px; border: none; border-radius: 4px; background: #0073e6; color: #fff; cursor: pointer; }
        .error { color: #a00; margin-bottom: 16px; }
        nav a { margin-right: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="cadastro-usuario.php">Cadastrar</a>
            <a href="lista-usuarios.php">Lista de Usuários</a>
        </nav>

        <?php if ($error) : ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES); ?>" required>
            </div>
            <div class="input-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
