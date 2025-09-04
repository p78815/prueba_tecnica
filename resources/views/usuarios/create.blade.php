@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Crear Usuario</h1>

    <form action="/usuarios" method="POST">
        @csrf

        <label for="name">Nombre</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="estado">Estado</label>
        <select name="estado" required>
            <option value="activo">Activo</option>
            <option value="restringido">Restringido</option>
        </select>
        @error('estado') <p>{{ $message }}</p> @enderror

        <label for="password">Contraseña</label>
        <input type="password" name="password" required>
        @error('password') <p>{{ $message }}</p> @enderror

        <label for="password_confirmation">Confirmar Contraseña</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Guardar</button>
    </form>
@endsection
