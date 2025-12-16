@extends('layout')

@section('content')
<h2>Editar Proveedor</h2>

<form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="name" value="{{ $supplier->name }}" required>
    <br><br>
    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('suppliers.index') }}">Volver al listado</a>
@endsection