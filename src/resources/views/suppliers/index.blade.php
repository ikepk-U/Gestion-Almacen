@extends('layout')

@section('content')
<h2>Listado de Proveedores</h2>
<a href="{{ route('suppliers.create') }}">Crear Nuevo Proveedor</a>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Productos</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($suppliers as $supplier)
        <tr>
            <td>{{ $supplier->id }}</td>
            <td>{{ $supplier->name }}</td>
            <td>
                <ul>
                    @foreach($supplier->products as $product)
                        <li>{{ $product->name }}</li>
                    @endforeach
                </ul>
            </td>
            <td>
                <a href="{{ route('suppliers.edit', $supplier->id) }}">Editar</a> |
                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection