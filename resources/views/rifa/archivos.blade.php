@extends('layouts.app')

@section('content')
<h2>Comprobantes Almacenados</h2>
@if(count($archivos) > 0)
    <ul>
        @foreach($archivos as $archivo)
            <li>
                <a href="{{ asset('storage/' . $archivo) }}" target="_blank">{{ basename($archivo) }}</a>
            </li>
        @endforeach
    </ul>
@else
    <p>No hay comprobantes subidos todavía.</p>
@endif
@endsection