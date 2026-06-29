<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Sistema de Salud UPTEX</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 min-h-screen flex items-center justify-center">

    <div class="bg-gray-800 rounded-2xl shadow-2xl p-8 w-full max-w-md border border-gray-700">

        <div class="text-center mb-8">
            <div class="bg-gray-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">Panel de Administracion</h1>
            <p class="text-gray-400 text-sm">Acceso restringido</p>
        </div>

        @if (session('error'))
            <div class="bg-red-900 border border-red-700 text-red-300 rounded-lg px-4 py-3 mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="usuario" class="block text-sm font-medium text-gray-300 mb-1">Usuario</label>
                <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}"
                    class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400 placeholder-gray-500"
                    placeholder="admin" required>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Contrasena</label>
                <input type="password" id="password" name="password"
                    class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400"
                    placeholder="••••••••" required>
            </div>

            <button type="submit"
                class="w-full bg-gray-600 hover:bg-gray-500 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200">
                Acceder
            </button>

            <a href="{{ route('login') }}"
                class="w-full mt-3 text-center block text-sm text-gray-400 hover:text-gray-300 transition-colors">
                ← Regresar al login principal
            </a>
        </form>

    </div>

</body>

</html>
