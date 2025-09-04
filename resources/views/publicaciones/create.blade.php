@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Crear Publicación</h1>

    <form action="/publicaciones" method="POST">
        @csrf

        <label for="titulo">Título</label>
        <input type="text" name="titulo" value="{{ old('titulo') }}" required>
        @error('titulo') <p>{{ $message }}</p> @enderror

        <label for="contenido">Contenido</label>
        <textarea name="contenido" rows="4" required>{{ old('contenido') }}</textarea>
        @error('contenido') <p>{{ $message }}</p> @enderror

        <label for="estado">Estado</label>
        <select name="estado" required>
            <option value="publico">Público</option>
            <option value="privado">Privado</option>
            <option value="borrador">Borrador</option>
        </select>
        @error('estado') <p>{{ $message }}</p> @enderror

        <button type="submit">Guardar</button>
    </form>
@endsection
