<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Sistema de Salud') - UPTEX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('estilos')
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">

    <div id="sidebarOverlay"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"
        onclick="cerrarSidebar()">
    </div>

    {{-- sidebar con altura completa y scroll interno en el nav --}}
    <aside id="sidebar"
        class="fixed lg:static inset-y-0 left-0 z-30 w-64 h-screen bg-white shadow-lg flex flex-col flex-shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200">

        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 text-white rounded-lg w-9 h-9 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-heartbeat text-sm"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm leading-tight">Sistema de Salud</p>
                    <p class="text-gray-400 text-xs">UPTEX</p>
                </div>
            </div>
            <button onclick="cerrarSidebar()" class="lg:hidden text-gray-400 hover:text-gray-600">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex-shrink-0">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Sesión activa</p>
            <p class="font-semibold text-gray-800 text-sm mt-0.5">{{ session('usuario_nombre') }}</p>
            <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full font-medium
                @if(session('usuario_rol') == 'administrador') bg-gray-100 text-gray-600
                @elseif(session('usuario_rol') == 'doctora') bg-blue-100 text-blue-700
                @elseif(session('usuario_rol') == 'enfermera') bg-green-100 text-green-700
                @elseif(session('usuario_rol') == 'nutriologa') bg-purple-100 text-purple-700
                @endif">
                {{ ucfirst(session('usuario_rol')) }}
            </span>
        </div>

        {{-- nav con scroll si hay muchos items --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 min-h-0">
            @php $rol = session('usuario_rol'); @endphp

            @if($rol == 'administrador')
                <x-nav-link href="{{ route('admin.dashboard') }}" icon="fa-house" :activo="request()->routeIs('admin.dashboard')">Dashboard</x-nav-link>
                <x-nav-link href="{{ route('admin.usuarios') }}" icon="fa-users" :activo="request()->routeIs('admin.usuarios*')">Usuarios</x-nav-link>
                <x-nav-link href="{{ route('admin.importar') }}" icon="fa-file-excel" :activo="request()->routeIs('admin.importar*')">Importar Excel</x-nav-link>
                <x-nav-link href="{{ route('admin.logs') }}" icon="fa-scroll" :activo="request()->routeIs('admin.logs')">Historial de actividades</x-nav-link>
                <x-nav-link href="{{ route('admin.perfil') }}" icon="fa-user-gear" :activo="request()->routeIs('admin.perfil')">Mi perfil</x-nav-link>
            @endif

            @if(in_array($rol, ['doctora', 'enfermera']))
                <x-nav-link href="{{ route('medico.dashboard') }}" icon="fa-house" :activo="request()->routeIs('medico.dashboard')">Dashboard</x-nav-link>
                <x-nav-link href="{{ route('medico.atenciones') }}" icon="fa-stethoscope" :activo="request()->routeIs('medico.atenciones*')">Atenciones médicas</x-nav-link>
                {{-- <x-nav-link href="{{ route('citas.medico') }}" icon="fa-calendar-days" :activo="request()->routeIs('citas.medico')">Citas médicas</x-nav-link> --}}
                <x-nav-link href="{{ route('planificacion.index') }}" icon="fa-shield-heart" :activo="request()->routeIs('planificacion.*')">Planificación familiar</x-nav-link>
                @if($rol == 'doctora')
                <x-nav-link href="{{ route('nutricion.dashboard') }}" icon="fa-apple-whole" :activo="request()->routeIs('nutricion.*')">Nutrición</x-nav-link>
                @endif
                <x-nav-link href="{{ route('medicamentos.index') }}" icon="fa-pills" :activo="request()->routeIs('medicamentos.*')">Medicamentos</x-nav-link>
                <x-nav-link href="{{ route('historial.index') }}" icon="fa-clock-rotate-left" :activo="request()->routeIs('historial.*')">Historial general</x-nav-link>
                <x-nav-link href="{{ route('reportes.estadisticas') }}" icon="fa-chart-bar" :activo="request()->routeIs('reportes.*')">Estadísticas</x-nav-link>
                @if($rol == 'doctora')
                    <x-nav-link href="{{ route('personal.index') }}" icon="fa-user-nurse" :activo="request()->routeIs('personal.*')">Personal</x-nav-link>
                @endif
                <x-nav-link href="{{ route('perfil.index') }}" icon="fa-user-circle" :activo="request()->routeIs('perfil.*')">Mi perfil</x-nav-link>
            @endif

            @if($rol == 'nutriologa')
                <x-nav-link href="{{ route('nutricion.dashboard') }}" icon="fa-house" :activo="request()->routeIs('nutricion.dashboard')">Dashboard</x-nav-link>
                <x-nav-link href="{{ route('nutricion.pacientes.index') }}" icon="fa-users" :activo="request()->routeIs('nutricion.pacientes*')">Pacientes</x-nav-link>
                <x-nav-link href="{{ route('nutricion.consultas') }}" icon="fa-apple-whole" :activo="request()->routeIs('nutricion.consultas*')">Consultas</x-nav-link>
                <x-nav-link href="{{ route('citas.nutricion') }}" icon="fa-calendar-days" :activo="request()->routeIs('citas.nutricion')">Citas</x-nav-link>
                <x-nav-link href="{{ route('historial.index') }}" icon="fa-clock-rotate-left" :activo="request()->routeIs('historial.*')">Historial general</x-nav-link>
                <x-nav-link href="{{ route('reportes.estadisticas') }}" icon="fa-chart-bar" :activo="request()->routeIs('reportes.*')">Estadísticas</x-nav-link>
                <x-nav-link href="{{ route('perfil.index') }}" icon="fa-user-circle" :activo="request()->routeIs('perfil.*')">Mi perfil</x-nav-link>
            @endif
        </nav>

        {{-- cerrar sesion siempre visible al fondo --}}
        <div class="p-4 border-t border-gray-200 flex-shrink-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 text-sm text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-2 rounded-lg transition-colors">
                    <i class="fas fa-right-from-bracket w-4"></i>
                    Cerrar sesión
                </button>
            </form>
        </div>

    </aside>

    {{-- contenido principal con scroll propio --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <div class="bg-white shadow-sm px-4 lg:px-8 py-4 flex items-center justify-between flex-shrink-0 z-10 no-print">
            <div class="flex items-center gap-3">
                <button onclick="abrirSidebar()"
                    class="lg:hidden text-gray-500 hover:text-gray-700 p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="text-base lg:text-lg font-bold text-gray-800 leading-tight">@yield('titulo', 'Dashboard')</h1>
                    <p class="text-xs text-gray-400 hidden sm:block">@yield('subtitulo', '')</p>
                </div>
            </div>
            <div class="hidden md:flex items-center gap-2 text-sm text-gray-500">
                <i class="fas fa-clock"></i>
                {{ now()->locale('es')->isoFormat('dddd D [de] MMMM, YYYY') }}
            </div>
        </div>

        <div class="flex-1 overflow-y-auto">
            <div class="px-4 lg:px-8 pt-4">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-4 flex items-center gap-2 text-sm">
                        <i class="fas fa-circle-check flex-shrink-0"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-4 flex items-center gap-2 text-sm">
                        <i class="fas fa-circle-exclamation flex-shrink-0"></i>
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <main class="px-4 lg:px-8 py-4">
                @yield('contenido')
            </main>
        </div>

    </div>

</div>

<script>
function abrirSidebar() {
    document.getElementById('sidebar').classList.remove('-translate-x-full');
    document.getElementById('sidebarOverlay').classList.remove('hidden');
}
function cerrarSidebar() {
    document.getElementById('sidebar').classList.add('-translate-x-full');
    document.getElementById('sidebarOverlay').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                const textoOriginal = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Guardando...';
                setTimeout(function() {
                    btn.disabled = false;
                    btn.innerHTML = textoOriginal;
                }, 10000);
            }
        });
    });
});
</script>

@stack('scripts')
</body>
</html>
