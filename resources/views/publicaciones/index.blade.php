@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Listado de Publicaciones</h1>

    <a href="/publicaciones/create" class="bg-blue-500 text-white px-4 py-2 mb-4 inline-block">Nueva Publicación</a>

    <table class="table-auto w-full mb-4 border">
        <thead>
            <tr>
                <th class="border px-4 py-2">Título</th>
                <th class="border px-4 py-2">Autor</th>
                <th class="border px-4 py-2">Estado</th>
                <th class="border px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($publicaciones as $publicacion)
                <tr>
                    <td class="border px-4 py-2">{{ $publicacion->titulo }}</td>
                    <td class="border px-4 py-2">{{ $publicacion->user->name }}</td>
                    <td class="border px-4 py-2">
                        <select class="estado-select" data-id="{{ $publicacion->id }}">
                            <option value="publico" {{ $publicacion->estado == 'publico' ? 'selected' : '' }}>Público</option>
                            <option value="privado" {{ $publicacion->estado == 'privado' ? 'selected' : '' }}>Privado</option>
                            <option value="borrador" {{ $publicacion->estado == 'borrador' ? 'selected' : '' }}>Borrador</option>
                        </select>
                    </td>
                    <td class="border px-4 py-2">
                        <a href="/publicaciones/{{ $publicacion->id }}/edit" class="text-blue-500">Editar</a>
                        <form action="/publicaciones/{{ $publicacion->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 ml-2">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $publicaciones->links() }}

    <script>
        document.querySelectorAll('.estado-select').forEach(select => {
            select.addEventListener('change', function () {
                const id = this.dataset.id;
                const estado = this.value;

                fetch(`/publicaciones/${id}/estado`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ estado })
                }).then(res => res.json())
                  .then(data => {
                      if (data.success) {
                          alert('Estado actualizado');
                      }
                  });
            });
        });
    </script>
@endsection
