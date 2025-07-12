<div class="bg-blue-500 rounded-lg shadow-md p-6 text-white flex items-center justify-between">
    <div>
        <p class="text-sm uppercase font-semibold opacity-80">{{ $title }}</p>
        <p class="text-3xl font-bold mt-1">{{ $value }}</p>
    </div>
    <div class="text-4xl opacity-70">
        {{-- يمكن استخدام أيقونات FontAwesome أو Heroicons هنا --}}
        {{-- مثال لأيقونات نصية بسيطة أو يمكنك استبدالها بـ SVG --}}
        @if ($icon == 'users')
            <i class="fas fa-users"></i>
        @elseif ($icon == 'calendar-alt')
            <i class="fas fa-calendar-alt"></i>
        @elseif ($icon == 'hourglass-half')
            <i class="fas fa-hourglass-half"></i>
        @elseif ($icon == 'check-circle')
            <i class="fas fa-check-circle"></i>
        @elseif ($icon == 'calendar-day')
            <i class="fas fa-calendar-day"></i>
        @elseif ($icon == 'calendar-days')
            <i class="fas fa-calendar-days"></i>
        @endif
        {{-- For now, just a placeholder if icons aren't set up yet --}}
        <i class="fa-solid fa-{{ $icon }}"></i>
    </div>
</div>
