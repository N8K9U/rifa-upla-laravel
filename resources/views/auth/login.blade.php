@extends('layouts.app')

@section('content')
<h2>Acceso Plataforma Web - Rifa UPLA</h2>
<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <div>
        <label>Usuario:</label><br>
        <input type="text" name="usuario" value="{{ old('usuario') }}" required>
    </div>
    <div>
        <label>Contraseña:</label><br>
        <input type="password" name="clave" required>
    </div>
    <div>
        <label>CAPTCHA: ¿Cuánto es <strong>{{ $num1 }} + {{ $num2 }}</strong>?</label><br>
        <input type="number" name="captcha" required>
    </div>
    <button type="submit" class="btn">Ingresar</button>
</form>
@endsection