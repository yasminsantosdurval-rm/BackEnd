@if (session('success'))
    <div class="alerta">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alerta" style="background: #f8d7da; color: #842029;">
        <strong>Verifique os campos:</strong>

        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif