<nav class="bg-gray-800 p-4 text-white">
    <a href="/usuarios" class="mr-4">Usuarios</a>
    <a href="/publicaciones" class="mr-4">Publicaciones</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Cerrar sesión
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</nav>
