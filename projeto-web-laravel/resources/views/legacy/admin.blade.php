<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <!-- <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .admin-container { max-width: 1200px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f4f4f4; font-weight: bold; }
        .actions form { display: inline; }
        .success { color: #080; margin-bottom: 16px; padding: 10px; background: #efe; border: 1px solid #0c0; border-radius: 4px; }
        .error { color: #c00; margin-bottom: 16px; padding: 10px; background: #fee; border: 1px solid #f00; border-radius: 4px; }
        button { padding: 6px 12px; margin: 2px; cursor: pointer; }
        .btn-editar { background: #0073e6; color: #fff; border: none; border-radius: 4px; }
        .btn-excluir { background: #c00; color: #fff; border: none; border-radius: 4px; }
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

    .admin-container {
        max-width: 1200px;
        margin: auto;
    }

    h1 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
    }

    h2 {
        color: #34495e;
        margin-bottom: 20px;
    }

    nav {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    nav a {
        text-decoration: none;
        color: #fff;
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

    nav button {
        border: none;
        background: #e74c3c;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        transition: .3s;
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
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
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
        transition: .3s;
    }

    tbody tr:hover {
        background: #f8f9fa;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    .actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .actions form {
        display: inline;
    }

    button {
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: .3s;
        font-weight: 500;
    }

    .btn-editar {
        background: #3498db;
        color: white;
    }

    .btn-editar:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    .btn-excluir {
        background: #e74c3c;
        color: white;
    }

    .btn-excluir:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }

    .success {
        background: #eafaf1;
        color: #27ae60;
        border-left: 5px solid #2ecc71;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .error {
        background: #fdecea;
        color: #c0392b;
        border-left: 5px solid #e74c3c;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    p em {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #7f8c8d;
        font-size: 16px;
    }

    @media (max-width: 768px) {
        body {
            padding: 15px;
        }

        nav {
            flex-direction: column;
            align-items: stretch;
        }

        nav a,
        nav button {
            text-align: center;
        }

        table {
            display: block;
            overflow-x: auto;
        }

        .actions {
            flex-direction: column;
        }
    }
</style>
</head>
<body>
    <div class="admin-container">
        <h1>Painel Administrativo</h1>
        <nav>
            <a href="{{ route('legacy.index') }}">Início</a>
            <a href="{{ route('legacy.index') }}">Lista de Usuários</a>
            <a href="{{ route('legacy.create') }}">Cadastrar Novo</a>
            @if(session('legacy_user_id'))
                <form style="display:inline" method="POST" action="{{ route('legacy.logout') }}">
                    @csrf
                    <button type="submit">Sair</button>
                </form>
            @else
                <a href="{{ route('legacy.login') }}">Login</a>
            @endif
        </nav>

        @if ($message)
            <div class="{{ $messageType }}">{{ $message }}</div>
        @endif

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
                @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->nome }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ $usuario->perfil?->nome ?? '-' }}</td>
                        <td>{!! nl2br(e($usuario->perfil?->descricao ?? '-')) !!}</td>
                        <td class="actions">
                            <a href="{{ route('legacy.edit', ['id' => $usuario->id]) }}">
                                <button class="btn-editar">Editar</button>
                            </a>
                            <form method="POST" style="display:inline;" action="{{ route('legacy.destroy', ['id' => $usuario->id]) }}" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                @csrf
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($usuarios->isEmpty())
            <p><em>Nenhum usuário cadastrado.</em></p>
        @endif
    </div>
</body>
</html>
