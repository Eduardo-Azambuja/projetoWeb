<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 420px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .input-group { margin-bottom: 14px; }
        input { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 4px; }
        button { padding: 10px 16px; border: none; border-radius: 4px; background: #0073e6; color: #fff; cursor: pointer; }
        .error { color: #a00; margin-bottom: 16px; }
        nav a { margin-right: 12px; }
    </style> -->

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: #f4f6f9;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        color: #333;
    }

    .container {
        width: 100%;
        max-width: 450px;
        background: #fff;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #2c3e50;
    }

    nav {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    nav a {
        text-decoration: none;
        color: white;
        background: #3498db;
        padding: 10px 18px;
        border-radius: 8px;
        transition: .3s;
        font-weight: 500;
    }

    nav a:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    .input-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #34495e;
    }

    input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #dcdde1;
        border-radius: 8px;
        font-size: 15px;
        transition: .3s;
        outline: none;
    }

    input:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: #3498db;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: .3s;
        margin-top: 10px;
    }

    button:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    .error {
        background: #fdecea;
        color: #c0392b;
        border-left: 5px solid #e74c3c;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .container {
            padding: 25px;
        }

        nav {
            flex-direction: column;
        }

        nav a {
            text-align: center;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <nav>
            <a href="{{ route('legacy.index') }}">Início</a>
            <a href="{{ route('legacy.create') }}">Cadastrar</a>
        </nav>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('legacy.login.post') }}" method="POST">
            @csrf
            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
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
