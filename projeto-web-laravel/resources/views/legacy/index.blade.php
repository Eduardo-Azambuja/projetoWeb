<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
    <!-- <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .actions a { margin-right: 8px; color: #0073e6; text-decoration: none; }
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

    h1 {
        text-align: center;
        margin-bottom: 30px;
        color: #2c3e50;
    }

    nav {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    nav a {
        text-decoration: none;
        color: white;
        background: #3498db;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s;
        font-weight: 500;
    }

    nav a:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    nav button {
        border: none;
        background: #e74c3c;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        font-size: 15px;
    }

    nav button:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    thead {
        background: #3498db;
        color: white;
    }

    th, td {
        padding: 16px;
        text-align: left;
    }

    tbody tr {
        border-bottom: 1px solid #eee;
        transition: 0.3s;
    }

    tbody tr:hover {
        background: #f8f9fa;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    .actions a {
        text-decoration: none;
        color: white;
        background: #2ecc71;
        padding: 8px 14px;
        border-radius: 6px;
        transition: 0.3s;
        display: inline-block;
    }

    .actions a:hover {
        background: #27ae60;
        transform: scale(1.05);
    }

    @media (max-width: 768px) {
        body {
            padding: 15px;
        }

        table {
            display: block;
            overflow-x: auto;
        }

        nav {
            flex-direction: column;
            align-items: stretch;
        }

        nav a,
        nav button {
            text-align: center;
        }
    }
</style>
</head>
<body>
    <h1>Usuários Cadastrados</h1>
    <nav>
        <a href="{{ route('legacy.index') }}">Início</a>
        <a href="{{ route('legacy.create') }}">Cadastrar novo usuário</a>
        @if(session('legacy_user_id'))
            <form style="display:inline" method="POST" action="{{ route('legacy.logout') }}">
                @csrf
                <button type="submit">Sair</button>
            </form>
        @else
            <a href="{{ route('legacy.login') }}">Login</a>
        @endif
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
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->nome }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->perfil?->nome ?? '-' }}</td>
                    <td>{!! nl2br(e($usuario->perfil?->descricao ?? '-')) !!}</td>
                    <td class="actions">
                        <a href="{{ route('legacy.edit', ['id' => $usuario->id]) }}">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
