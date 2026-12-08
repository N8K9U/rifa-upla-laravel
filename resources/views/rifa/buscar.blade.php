@extends('layouts.app')

@section('content')
<h2>Búsqueda de Participantes (Método GET)</h2>
<form action="{{ route('buscar') }}" method="GET">
    <input type="text" name="q" value="{{ $termino }}" placeholder="Ej: Universidad, Valparaiso...">
    <button type="submit" class="btn">Buscar</button>
</form>

@if($termino !== '')
    <h3>Resultados para "{{ $termino }}":</h3>
    @if(count($resultados) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Ciudad</th>
                    <th>Categoría</th>
                    <th>N° Rifa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resultados as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->apellido }}</td>
                    <td>{{ $p->ciudad }}</td>
                    <td>{{ $p->categoria }}</td>
                    <td>{{ $p->numero_rifa }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No se encontraron participantes con ese criterio.</p>
    @endif
@endif
@endsection