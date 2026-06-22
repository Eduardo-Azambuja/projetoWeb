<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <!-- <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 620px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .input-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 4px; }
        button { padding: 10px 16px; border: none; border-radius: 4px; background: #0073e6; color: #fff; cursor: pointer; }
        .errors { margin-bottom: 16px; color: #a00; }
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
        padding: 40px;
        color: #333;
    }

    .container {
        max-width: 700px;
        margin: auto;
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

    input,
    textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #dcdde1;
        border-radius: 8px;
        font-size: 15px;
        transition: .3s;
        outline: none;
    }

    input:focus,
    textarea:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
    }

    fieldset {
        margin-top: 25px;
        border: 1px solid #dcdde1;
        border-radius: 10px;
        padding: 20px;
    }

    legend {
        padding: 0 10px;
        font-weight: bold;
        color: #3498db;
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: #2ecc71;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: .3s;
        margin-top: 20px;
    }

    button:hover {
        background: #27ae60;
        transform: translateY(-2px);
    }

    .errors {
        background: #fdecea;
        color: #c0392b;
        border-left: 5px solid #e74c3c;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .errors ul {
        margin-left: 20px;
    }

    @media (max-width: 768px) {
        body {
            padding: 15px;
        }

        .container {
            padding: 20px;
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
        <h1>Editar Usuário</h1>
        <nav>
            <a href="{{ route('legacy.index') }}">Início</a>
            <a href="{{ route('legacy.index') }}">Lista de Usuários</a>
        </nav>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('legacy.update', ['id' => $usuario->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="input-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome', $usuario->nome) }}" required>
            </div>
            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" required>
            </div>
            <div class="input-group">
                <label for="senha">Nova senha (deixe em branco para manter a atual)</label>
                <input type="password" id="senha" name="senha">
            </div>
            <fieldset>
                <legend>Dados do Perfil</legend>
                <div class="input-group">
                    <label for="perfil_nome">Nome do perfil</label>
                    <input type="text" id="perfil_nome" name="perfil_nome" value="{{ old('perfil_nome', $usuario->perfil?->nome) }}">
                </div>
                <div class="input-group">
                    <label for="perfil_descricao">Descrição do perfil</label>
                    <textarea id="perfil_descricao" name="perfil_descricao" rows="4">{{ old('perfil_descricao', $usuario->perfil?->descricao) }}</textarea>
                </div>
            </fieldset>
            <button type="submit">Salvar alterações</button>
        </form>
    </div>
</body>
</html>
