@props(['href', 'icon', 'activo' => false])

<a href="{{ $href }}"
   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
          {{ $activo
             ? 'bg-blue-50 text-blue-700'
             : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
    <i class="fas {{ $icon }} w-4 text-center {{ $activo ? 'text-blue-600' : 'text-gray-400' }}"></i>
    {{ $slot }}
</a>
