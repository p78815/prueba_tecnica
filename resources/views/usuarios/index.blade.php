@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Listado de Usuarios</h1>

    <a href="/usuarios/create" class="bg-blue-500 text-white px-4 py-2 mb-4 inline-block">Nuevo Usuario</a>

    <table class="table-auto w-full mb-4 border">
        <thead>
            <tr>
                <th class="px-4 py-2 border">Nombre</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Estado</th>
                <th class="px-4 py-2 border">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td class="border px-4 py-2">{{ $usuario->name }}</td>
                    <td class="border px-4 py-2">{{ $usuario->email }}</td>
                    <td class="border px-4 py-2">{{ $usuario->estado }}</td>
                    <td class="border px-4 py-2">
                        <a href="/usuarios/{{ $usuario->id }}/edit" class="text-blue-500">Editar</a>
                        <form action="/usuarios/{{ $usuario->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 ml-2">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $usuarios->links() }}
@endsection
