@extends('layouts.app')

@section('content')
<h2>Reserva de Números de Rifa</h2>
<form action="{{ route('rifa.reservar') }}" method="POST">
    @csrf
    <label>Número a reservar (1 al 100):</label>
    <input type="number" name="numero" min="1" max="100" required>
    <button type="submit" class="btn">Reservar</button>
</form>

<h3>Números Reservados en Sesión (Persistencia F5):</h3>
@if(count($reservados) > 0)
    <p><strong>{{ implode(', ', $reservados) }}</strong></p>
    <form action="{{ route('rifa.liberar') }}" method="POST">
        @csrf
        <button type="submit" class="btn" style="background:#b91c1c;">Liberar Todos</button>
    </form>
@else
    <p>Aún no has reservado números.</p>
@endif
@endsection