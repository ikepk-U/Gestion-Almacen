@extends('layout')

@section('content')
<h2>Perfil del Usuario</h2>
<p>Nombre: {{ $user->name }}</p>
<p>Email: {{ $user->email }}</p>
<p>Teléfono: {{ $user->profile->phone ?? 'No definido' }}</p>
<p>Dirección: {{ $user->profile->address ?? 'No definido' }}</p>
<p>Edad: {{ $user->profile->age ?? 'No definido' }}</p>
@endsection
