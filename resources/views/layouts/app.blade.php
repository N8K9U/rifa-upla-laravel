<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rifa UPLA - Laravel MVC</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 750px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        nav { background: #1e3a8a; padding: 12px 20px; border-radius: 6px; margin-bottom: 20px; display: flex; gap: 15px; align-items: center; }
        nav a, nav button { color: #fff; text-decoration: none; font-weight: bold; background: none; border: none; cursor: pointer; font-size: 14px; }
        nav a:hover, nav button:hover { text-decoration: underline; }
        .alert-ok { background: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        input, button.btn { padding: 8px 12px; margin: 5px 0; border-radius: 4px; border: 1px solid #ccc; }
        button.btn { background: #1e3a8a; color: #fff; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>
<div class="container">
    @auth
    <nav>
        <a href="{{ route('panel') }}">Panel</a>
        <a href="{{ route('rifa') }}">Rifa</a>
        <a href="{{ route('buscar') }}">Buscar</a>
        <a href="{{ route('subir') }}">Subir Comprobante</a>
        <a href="{{ route('archivos') }}">Archivos</a>
        <form action="{{ route('salir') }}" method="POST" style="margin-left:auto;">
            @csrf
            <button type="submit">Cerrar Sesión ({{ Auth::user()->name }})</button>
        </form>
    </nav>
    @endauth

    @if(session('exito'))
        <div class="alert-ok">{{ session('exito') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-err">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>