@extends('layout')

@section('content')
<h2>Crear Proveedor</h2>

<form action="{{ route('suppliers.store') }}" method="POST">
    @csrf
    <label>Nombre:</label>
    <input type="text" name="name" required>
    <br><br>
    <button type="submit">Guardar</button>
</form>

<a href="{{ route('suppliers.index') }}">Volver al listado</a>
@endsection