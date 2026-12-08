@extends('layouts.app')

@section('content')
<h2>Panel Principal - Sistema Rifa UPLA</h2>
<p>Bienvenido, <strong>{{ Auth::user()->name }}</strong>. Has iniciado sesión correctamente utilizando el sistema de autenticación nativo de Laravel.</p>
<ul>
    <li><a href="{{ route('rifa') }}">Reservar Números de Rifa</a></li>
    <li><a href="{{ route('buscar') }}">Buscar Participantes</a></li>
    <li><a href="{{ route('subir') }}">Subir Comprobante de Pago</a></li>
    <li><a href="{{ route('archivos') }}">Ver Comprobantes Subidos</a></li>
</ul>
@endsection