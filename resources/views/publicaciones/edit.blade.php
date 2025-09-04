@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Editar Publicación</h1>

    <form action="/publicaciones/{{ $publicacion->id }}" method="POST">
        @csrf
        @method('PUT')

        <label for="titulo">Título</label>
        <input type="text" name="titulo" value="{{ old('titulo', $publicacion->titulo) }}" required>
        @error('titulo') <p>{{ $message }}</p> @enderror

        <label for="contenido">Contenido</label>
        <textarea name="contenido" rows="4" required>{{ old('contenido', $publicacion->contenido) }}</textarea>
        @error('contenido') <p>{{ $message }}</p> @enderror

        <label for="estado">Estado</label>
        <select name="estado" required>
            <option value="publico" {{ $publicacion->estado == 'publico' ? 'selected' : '' }}>Público</option>
            <option value="privado" {{ $publicacion->estado == 'privado' ? 'selected' : '' }}>Privado</option>
            <option value="borrador" {{ $publicacion->estado == 'borrador' ? 'selected' : '' }}>Borrador</option>
        </select>
        @error('estado') <p>{{ $message }}</p> @enderror

        <button type="submit">Actualizar</button>
    </form>
@endsection
