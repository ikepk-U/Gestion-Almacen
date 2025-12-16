@extends('layout')

@section('content')
<h2>Inventario completo (Categorías y Productos)</h2>

<!-- FORMULARIO RÁPIDO: Crear nueva categoría al principio -->
<section>
    <h3>Crear categoría</h3>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <label>Nombre:<br><input type="text" name="name" required></label><br>
        <label>Descripción:<br><textarea name="description"></textarea></label><br>
        <button type="submit">Crear Categoría</button>
    </form>
</section>

<hr>

@foreach($categories as $category)
<article id="cat-{{ $category->id }}">
    <h3>{{ $category->name }}</h3>
    <p>{{ $category->description }}</p>

    <!-- Acciones categoría -->
    <div>
        <button type="button" onclick="toggleForm('edit-cat-{{ $category->id }}')">Editar categoría</button>

        <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('¿Borrar categoría y todos sus productos?')">Borrar categoría</button>
        </form>
    </div>

    <!-- Formulario inline para editar categoría (oculto por defecto) -->
    <div id="edit-cat-{{ $category->id }}" style="display:none; margin-top:8px;">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <label>Nombre:<br><input type="text" name="name" value="{{ $category->name }}" required></label><br>
            <label>Descripción:<br><textarea name="description">{{ $category->description }}</textarea></label><br>
            <button type="submit">Guardar cambios</button>
            <button type="button" onclick="toggleForm('edit-cat-{{ $category->id }}')">Cancelar</button>
        </form>
    </div>

    <h4>Productos de esta categoría</h4>

    <!-- Tabla de productos -->
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($category->products as $product)
            <tr id="prod-{{ $product->id }}">
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <button type="button" onclick="toggleForm('edit-prod-{{ $product->id }}')">Editar</button>

                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Borrar producto?')">Borrar</button>
                    </form>
                </td>
            </tr>

            <!-- Formulario inline para editar producto -->
            <tr id="edit-prod-{{ $product->id }}" style="display:none;">
                <td colspan="5">
                    <form action="{{ route('products.update', $product) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label>Nombre:<br><input type="text" name="name" value="{{ $product->name }}" required></label><br>
                        <label>Precio:<br><input type="number" step="0.01" name="price" value="{{ $product->price }}" required></label><br>
                        <label>Stock:<br><input type="number" name="stock" value="{{ $product->stock }}" required></label><br>
                        <label>Categoría:<br>
                            <select name="category_id" required>
                                @foreach(\App\Models\Category::all() as $catOpt)
                                    <option value="{{ $catOpt->id }}" {{ $product->category_id == $catOpt->id ? 'selected' : '' }}>
                                        {{ $catOpt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label><br>
                        <button type="submit">Guardar producto</button>
                        <button type="button" onclick="toggleForm('edit-prod-{{ $product->id }}')">Cancelar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Formulario inline para crear producto en esta categoría -->
    <div style="margin-top:8px;">
        <button type="button" onclick="toggleForm('create-prod-{{ $category->id }}')">Crear producto en {{ $category->name }}</button>

        <div id="create-prod-{{ $category->id }}" style="display:none; margin-top:6px;">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <input type="hidden" name="category_id" value="{{ $category->id }}">
                <label>Nombre:<br><input type="text" name="name" required></label><br>
                <label>Precio:<br><input type="number" step="0.01" name="price" required></label><br>
                <label>Stock:<br><input type="number" name="stock" required></label><br>
                <button type="submit">Crear producto</button>
                <button type="button" onclick="toggleForm('create-prod-{{ $category->id }}')">Cancelar</button>
            </form>
        </div>
    </div>

    <hr>
</article>
@endforeach

<!-- small JS toggle -->
<script>
function toggleForm(id){
    const el = document.getElementById(id);
    if(!el) return;
    el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'block' : 'none';
}
</script>

@endsection
