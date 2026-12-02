<form action="{{ route('ordens.index') }}" method="GET">

    <input
        type="text"
        name="busca"
        placeholder="Buscar por código ou título"
        value="{{ request('busca') }}"
    >

    <select name="status">
        <option value="">Todos os status</option>

        <option value="Aberta" {{ request('status') == 'Aberta' ? 'selected' : '' }}>
            Aberta
        </option>

        <option value="Em andamento" {{ request('status') == 'Em andamento' ? 'selected' : '' }}>
            Em andamento
        </option>

        <option value="Concluída" {{ request('status') == 'Concluída' ? 'selected' : '' }}>
            Concluída
        </option>
    </select>

    <button type="submit">Filtrar</button>

    <a href="{{ route('ordens.index') }}">
        <button type="button">Limpar</button>
    </a>

</form>