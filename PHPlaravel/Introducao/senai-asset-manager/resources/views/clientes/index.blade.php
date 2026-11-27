<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }}</title>
</head>
<body>
    <h1>{{ $titulo }}</h1>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    <a href="{{ route('clientes.create') }}">Cadastrar cliente</a>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Razão social</th>
            <th>CNPJ</th>
            <th>Setor</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        @foreach ($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->razao_social }}</td>
                <td>{{ $cliente->cnpj }}</td>
                <td>{{ $cliente->setor }}</td>
                <td>{{ $cliente->status }}</td>
                <td>
                    <a href="{{ route('clientes.show', $cliente->id) }}">Ver</a>
                    <a href="{{ route('clientes.edit', $cliente->id) }}">Editar</a>

                    <form action="{{ route('clientes.status', $cliente->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit">
                            Alterar status
                        </button>
                    </form>

                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>