@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Editar Usuario</h1>

    <form action="/usuarios/{{ $usuario->id }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre</label>
        <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="estado">Estado</label>
        <select name="estado" required>
            <option value="activo" @if($usuario->estado == 'activo') selected @endif>Activo</option>
            <option value="restringido" @if($usuario->estado == 'restringido') selected @endif>Restringido</option>
        </select>
        @error('estado') <p>{{ $message }}</p> @enderror

        <label for="password">Nueva Contraseña (opcional)</label>
        <input type="password" name="password">
        @error('password') <p>{{ $message }}</p> @enderror

        <label for="password_confirmation">Confirmar Contraseña</label>
        <input type="password" name="password
