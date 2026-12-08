@extends('layouts.app')

@section('content')
<h2>Subir Comprobante</h2>
<form action="{{ route('subir.post') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" required><br>
    <button type="submit" class="btn">Subir Archivo</button>
</form>
@endsection