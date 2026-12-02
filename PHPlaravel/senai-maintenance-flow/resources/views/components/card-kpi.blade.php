@props(['titulo', 'valor'])

<div style="
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 5px #ddd;
">
    <h3>{{ $titulo }}</h3>
    <h2 style="margin-top: 10px;">{{ $valor }}</h2>
</div>