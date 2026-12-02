<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'SENAI Maintenance Flow')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #b42318;
            color: white;
            padding: 20px 40px;
        }

        header h1 {
            font-size: 22px;
        }

        nav {
            background: white;
            padding: 15px 40px;
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #ddd;
        }

        nav a {
            color: #444;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #b42318;
        }

        main {
            padding: 30px 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .alerta {
            padding: 15px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @stack('estilos')
    </style>
</head>
<body>

    <header>
        <h1>SENAI Maintenance Flow</h1>
        <p>Sistema de Gestão de Manutenção Industrial</p>
    </header>

    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('equipamentos.index') }}">Equipamentos</a>
        <a href="{{ route('ordens.index') }}">Ordens de Serviço</a>
    </nav>

    <main class="container">

        <x-alert />

        @yield('conteudo')

    </main>

    @stack('scripts')

</body>
</html>