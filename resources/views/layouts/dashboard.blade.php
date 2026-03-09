<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hermez La Paz')</title>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar collapsed" id="sidebar">
        <span>Hola, {{ Auth::user()->name ?? 'invitado' }}</span>
        <h2>Hermez</h2>

        {{-- ================== VISTAS COMUNES PARA TODOS ================== --}}
        <a href="{{ url('/mapa') }}">Mapa</a>
        <a href="{{ url('/reportes') }}">Reportes</a>

        {{-- ================== OPCIONES SOLO PARA ADMIN ================== --}}
        @if(Auth::check() && Auth::user()->role->nombre === 'admin')
            <a href="{{ url('/usuarios') }}">usuarios</a>
            <a href="{{ url('/lineas') }}">lineas</a>
            <a href="{{ url('/vehiculos') }}">Vehículos</a>
            <a href="{{ url('/chofervehiculo') }}">asignar vehiculos</a>
        @endif

        {{-- ================== OPCIONES SOLO PARA CHOFER (si se agregan más adelante) ================== --}}
        @if(Auth::check() && Auth::user()->role->nombre === 'chofer')
        <a href="{{ url('/vehiculo-estados/create') }}">registrar estado de vehiculos</a>
        @endif

        {{-- ================== SESIÓN ================== --}}
<hr>
@if(Auth::check())
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Cerrar sesión
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
@else
    <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
@endif


        <!-- Botón colapsable -->
        <div class="toggle-btn" id="toggleBtn">&#9654;</div>
    </div>

    <!-- Contenido principal -->
    <div class="main-content @yield('main-class')" id="mainContent">
        @yield('content')
    </div>

    <script>
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            toggleBtn.innerHTML = sidebar.classList.contains('collapsed') ? '&#9654;' : '&#9664;';
            mainContent.style.marginLeft = sidebar.classList.contains('collapsed') ? '60px' : '250px';
        });
    </script>
</body>
</html>
