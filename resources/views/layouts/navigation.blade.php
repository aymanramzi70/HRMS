{{-- <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>


                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('messages.Dashboard') }}
                    </x-nav-link>

                    @can('view employees')
                        <x-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                            <i class="fas fa-users mr-2"></i> {{ __('messages.Employees') }}
                        </x-nav-link>
                    @endcan

                    @can('view attendance')
                        <x-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">
                            <i class="fas fa-clock mr-2"></i> {{ __('messages.Attendance') }}
                        </x-nav-link>
                    @endcan

                    @can('view leaves')
                        <x-nav-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                            <i class="fas fa-calendar-alt mr-2"></i> {{ __('messages.Leaves') }}
                        </x-nav-link>
                    @endcan

                    @can('view documents')
                        <x-nav-link :href="route('documents.index')" :active="request()->routeIs('documents.*')">
                            <i class="fas fa-file-alt mr-2"></i> {{ __('messages.Documents') }}
                        </x-nav-link>
                    @endcan

                    @can('manage departments')
                        <x-nav-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                            <i class="fas fa-building mr-2"></i> {{ __('messages.Departments') }}
                        </x-nav-link>
                    @endcan

                    @can('manage designations')
                        <x-nav-link :href="route('designations.index')" :active="request()->routeIs('designations.*')">
                            <i class="fas fa-briefcase mr-2"></i> {{ __('messages.Designations') }}
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Settings Dropdown & Notifications & Language Switcher -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="60">
                    <x-slot name="trigger">
                        <button
                            class="relative inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <i class="fas fa-bell"></i>
                            @if (Auth::user()->unreadNotifications->count() > 0)
                                <span
                                    class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full transform translate-x-1/2 -translate-y-1/2">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('messages.Notifications') }}
                        </div>
                        @forelse (Auth::user()->unreadNotifications->take(5) as $notification)
                            <x-dropdown-link href="{{ route('notifications.markAsRead', $notification->id) }}">
                                <div class="text-sm font-semibold text-gray-800">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.New Leave Request') }}
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Leave Status Updated') }}
                                    @else
                                        {{ __('messages.New Notification') }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-600">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.By') }}
                                        {{ app()->getLocale() == 'ar' ? $notification->data['employee_name_ar'] : $notification->data['employee_name_en'] }}
                                        ({{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }})
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Your request for') }}
                                        {{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }}
                                        {{ __('messages.is now') }}
                                        {{ __('messages.' . ucfirst($notification->data['new_status'])) }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}</div>
                            </x-dropdown-link>
                        @empty
                            <div class="block px-4 py-2 text-sm text-gray-600">
                                {{ __('messages.No new notifications.') }}
                            </div>
                        @endforelse
                        @if (Auth::user()->notifications->count() > 0)
                            <x-dropdown-link href="{{ route('notifications.index') }}"
                                class="text-center text-blue-600">
                                {{ __('messages.View All Notifications') }}
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('messages.Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                                {{ __('messages.Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <div
                    class="ms-3 relative flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', 'en') }}" class="text-sm text-gray-700 underline mx-2">English</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'ar') }}" class="text-sm text-gray-700 underline mx-2">العربية</a>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (for mobile) -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('messages.Dashboard') }}
            </x-responsive-nav-link>

            @can('view employees')
                <x-responsive-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                    {{ __('messages.Employees') }}
                </x-responsive-nav-link>
            @endcan

            @can('view attendance')
                <x-responsive-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">
                    {{ __('messages.Attendance') }}
                </x-responsive-nav-link>
            @endcan

            @can('view leaves')
                <x-responsive-nav-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                    {{ __('messages.Leaves') }}
                </x-responsive-nav-link>
            @endcan

            @can('view documents')
                <x-responsive-nav-link :href="route('documents.index')" :active="request()->routeIs('documents.*')">
                    {{ __('messages.Documents') }}
                </x-responsive-nav-link>
            @endcan

            @can('manage departments')
                <x-responsive-nav-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                    {{ __('messages.Departments') }}
                </x-responsive-nav-link>
            @endcan

            @can('manage designations')
                <x-responsive-nav-link :href="route('designations.index')" :active="request()->routeIs('designations.*')">
                    {{ __('messages.Designations') }}
                </x-responsive-nav-link>
            @endcan
        </div>
        @can('view reports')
        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
            <i class="fas fa-chart-line mr-2"></i> {{ __('messages.Reports') }}
        </x-nav-link>
        @endcan
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                    {{ __('messages.Notifications') }}
                    @if (Auth::user()->unreadNotifications->count() > 0)
                        <span
                            class="ms-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                            {{ Auth::user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('messages.Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('messages.Log Out') }}
                    </x-responsive-nav-link>
                </form>

                <div
                    class="px-4 py-2 text-sm flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="text-gray-600 hover:text-gray-800 {{ app()->getLocale() == 'en' ? 'font-bold underline' : '' }}">English</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'ar') }}"
                        class="text-gray-600 hover:text-gray-800 {{ app()->getLocale() == 'ar' ? 'font-bold underline' : '' }}">العربية</a>
                </div>
            </div>
        </div>
    </div>
</nav> --}}
{{-- <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('messages.Dashboard') }}
                    </x-nav-link>

                    @can('view employees')
                        <x-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                            <i class="fas fa-users mr-2"></i> {{ __('messages.Employees') }}
                        </x-nav-link>
                    @endcan

                    @can('view attendance')
                        <x-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">
                            <i class="fas fa-clock mr-2"></i> {{ __('messages.Attendance') }}
                        </x-nav-link>
                    @endcan

                    @can('view leaves')
                        <x-nav-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                            <i class="fas fa-calendar-alt mr-2"></i> {{ __('messages.Leaves') }}
                        </x-nav-link>
                    @endcan

                    @can('view documents')
                        <x-nav-link :href="route('documents.index')" :active="request()->routeIs('documents.*')">
                            <i class="fas fa-file-alt mr-2"></i> {{ __('messages.Documents') }}
                        </x-nav-link>
                    @endcan

                    @can('manage departments')
                        <x-nav-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                            <i class="fas fa-building mr-2"></i> {{ __('messages.Departments') }}
                        </x-nav-link>
                    @endcan

                    @can('manage designations')
                        <x-nav-link :href="route('designations.index')" :active="request()->routeIs('designations.*')">
                            <i class="fas fa-briefcase mr-2"></i> {{ __('messages.Designations') }}
                        </x-nav-link>
                    @endcan

                    @can('view reports')
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                            <i class="fas fa-chart-line mr-2"></i> {{ __('messages.Reports') }}
                        </x-nav-link>
                    @endcan
                    @can('manage users and roles')
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            <i class="fas fa-user-shield mr-2"></i> {{ __('messages.User Management') }}
                        </x-nav-link>
                    @endcan
                    @can('manage assets')
                        <x-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                            <i class="fas fa-laptop-house mr-2"></i> {{ __('messages.Assets') }}
                        </x-nav-link>
                    @endcan
                    @can('manage settings')
                        <x-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')">
                            <i class="fas fa-cogs mr-2"></i> {{ __('messages.Settings') }}
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Settings Dropdown & Notifications & Language Switcher -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="60">
                    <x-slot name="trigger">
                        <button
                            class="relative inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <i class="fas fa-bell"></i>
                            @if (Auth::user()->unreadNotifications->count() > 0)
                                <span
                                    class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full transform translate-x-1/2 -translate-y-1/2">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('messages.Notifications') }}
                        </div>
                        @forelse (Auth::user()->unreadNotifications->take(5) as $notification)
                            <x-dropdown-link href="{{ route('notifications.markAsRead', $notification->id) }}">
                                <div class="text-sm font-semibold text-gray-800">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.New Leave Request') }}
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Leave Status Updated') }}
                                    @else
                                        {{ __('messages.New Notification') }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-600">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.By') }}
                                        {{ app()->getLocale() == 'ar' ? $notification->data['employee_name_ar'] : $notification->data['employee_name_en'] }}
                                        ({{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }})
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Your request for') }}
                                        {{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }}
                                        {{ __('messages.is now') }}
                                        {{ __('messages.' . ucfirst($notification->data['new_status'])) }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}</div>
                            </x-dropdown-link>
                        @empty
                            <div class="block px-4 py-2 text-sm text-gray-600">
                                {{ __('messages.No new notifications.') }}
                            </div>
                        @endforelse
                        @if (Auth::user()->notifications->count() > 0)
                            <x-dropdown-link href="{{ route('notifications.index') }}"
                                class="text-center text-blue-600">
                                {{ __('messages.View All Notifications') }}
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('messages.Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                                {{ __('messages.Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <div
                    class="ms-3 relative flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', 'en') }}" class="text-sm text-gray-700 underline mx-2">English</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'ar') }}" class="text-sm text-gray-700 underline mx-2">العربية</a>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (for mobile) -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('messages.Dashboard') }}
            </x-responsive-nav-link>

            @can('view employees')
                <x-responsive-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                    {{ __('messages.Employees') }}
                </x-responsive-nav-link>
            @endcan

            @can('view attendance')
                <x-responsive-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">
                    {{ __('messages.Attendance') }}
                </x-responsive-nav-link>
            @endcan

            @can('view leaves')
                <x-responsive-nav-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                    {{ __('messages.Leaves') }}
                </x-responsive-nav-link>
            @endcan

            @can('view documents')
                <x-responsive-nav-link :href="route('documents.index')" :active="request()->routeIs('documents.*')">
                    {{ __('messages.Documents') }}
                </x-responsive-nav-link>
            @endcan

            @can('manage departments')
                <x-responsive-nav-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                    {{ __('messages.Departments') }}
                </x-responsive-nav-link>
            @endcan

            @can('manage designations')
                <x-responsive-nav-link :href="route('designations.index')" :active="request()->routeIs('designations.*')">
                    {{ __('messages.Designations') }}
                </x-responsive-nav-link>
            @endcan

            @can('view reports')
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                    {{ __('messages.Reports') }}
                </x-responsive-nav-link>
            @endcan
            @can('manage users and roles')
                <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    <i class="fas fa-user-shield mr-2"></i> {{ __('messages.User Management') }}
                </x-nav-link>
            @endcan
            @can('manage assets')
                <x-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                    <i class="fas fa-laptop-house mr-2"></i> {{ __('messages.Assets') }}
                </x-nav-link>
            @endcan
            @can('manage settings')
                <x-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')">
                    <i class="fas fa-cogs mr-2"></i> {{ __('messages.Settings') }}
                </x-nav-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                    {{ __('messages.Notifications') }}
                    @if (Auth::user()->unreadNotifications->count() > 0)
                        <span
                            class="ms-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                            {{ Auth::user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('messages.Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('messages.Log Out') }}
                    </x-responsive-nav-link>
                </form>

                <div
                    class="px-4 py-2 text-sm flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="text-gray-600 hover:text-gray-800 {{ app()->getLocale() == 'en' ? 'font-bold underline' : '' }}">English</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'ar') }}"
                        class="text-gray-600 hover:text-gray-800 {{ app()->getLocale() == 'ar' ? 'font-bold underline' : '' }}">العربية</a>
                </div>
            </div>
        </div>
    </div>
</nav> --}}



<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="fas fa-home mr-2"></i> {{ __('messages.Dashboard') }}
                    </x-nav-link>

                    {{-- Employee Management --}}
                    @can('view employees')
                        <x-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                            <i class="fas fa-users mr-2"></i> {{ __('messages.Employees') }}
                        </x-nav-link>
                    @endcan

                    {{-- Attendance Management --}}
                    @can('view attendance')
                        <x-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">
                            <i class="fas fa-clock mr-2"></i> {{ __('messages.Attendance') }}
                        </x-nav-link>
                    @endcan

                    {{-- Leave Management --}}
                    @can('view leaves')
                        <x-nav-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                            <i class="fas fa-calendar-alt mr-2"></i> {{ __('messages.Leaves') }}
                        </x-nav-link>
                    @endcan

                    {{-- Document Management --}}
                    @can('view documents')
                        <x-nav-link :href="route('documents.index')" :active="request()->routeIs('documents.*')">
                            <i class="fas fa-file-alt mr-2"></i> {{ __('messages.Documents') }}
                        </x-nav-link>
                    @endcan

                    {{-- Asset Management --}}
                    @can('manage assets')
                        <x-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                            <i class="fas fa-laptop-house mr-2"></i> {{ __('messages.Assets') }}
                        </x-nav-link>
                    @endcan

                    {{-- Reports --}}
                    @can('view reports')
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                            <i class="fas fa-chart-line mr-2"></i> {{ __('messages.Reports') }}
                        </x-nav-link>
                    @endcan

                    {{-- Administration Dropdown (جديد) --}}
                    {{-- هذا الشرط يضمن ظهور القائمة المنسدلة فقط إذا كان للمستخدم أي من هذه الصلاحيات --}}
                    @if (Auth::user()->hasAnyPermission([
                            'manage departments',
                            'manage designations',
                            'manage users and roles',
                            'manage settings',
                        ]))
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div><i class="fas fa-cogs mr-2"></i> {{ __('messages.Administration') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('messages.Admin Tools') }}
                                </div>
                                {{-- Department Management --}}
                                @can('manage departments')
                                    <x-dropdown-link :href="route('departments.index')">
                                        <i class="fas fa-building mr-2"></i> {{ __('messages.Departments') }}
                                    </x-dropdown-link>
                                @endcan

                                {{-- Designation Management --}}
                                @can('manage designations')
                                    <x-dropdown-link :href="route('designations.index')">
                                        <i class="fas fa-briefcase mr-2"></i> {{ __('messages.Designations') }}
                                    </x-dropdown-link>
                                @endcan

                                {{-- User & Role Management --}}
                                @can('manage users and roles')
                                    <x-dropdown-link :href="route('users.index')">
                                        <i class="fas fa-user-shield mr-2"></i> {{ __('messages.User Management') }}
                                    </x-dropdown-link>
                                @endcan

                                {{-- General Settings --}}
                                @can('manage settings')
                                    <x-dropdown-link :href="route('admin.settings.index')">
                                        <i class="fas fa-cogs mr-2"></i> {{ __('messages.Settings') }}
                                    </x-dropdown-link>
                                @endcan
                                {{-- Activity Log --}}
                                @can('view activity log')
                                    <x-dropdown-link :href="route('activity-logs.index')">
                                        <i class="fas fa-history mr-2"></i> {{ __('messages.Activity Log') }}
                                    </x-dropdown-link>
                                @endcan
                                {{-- Leave Balances (جديد) --}}
                                @can('manage leave balances')
                                    <x-dropdown-link :href="route('leave_balances.index')">
                                        <i class="fas fa-balance-scale mr-2"></i> {{ __('messages.Leave Balances') }}
                                    </x-dropdown-link>
                                @endcan
                            </x-slot>
                        </x-dropdown>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown & Notifications & Language Switcher (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                {{-- Notifications Icon --}}
                <x-dropdown align="right" width="60">
                    <x-slot name="trigger">
                        <button
                            class="relative inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <i class="fas fa-bell"></i>
                            @if (Auth::user()->unreadNotifications->count() > 0)
                                <span
                                    class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full transform translate-x-1/2 -translate-y-1/2">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('messages.Notifications') }}
                        </div>
                        @forelse (Auth::user()->unreadNotifications->take(5) as $notification)
                            <x-dropdown-link href="{{ route('notifications.markAsRead', $notification->id) }}">
                                <div class="text-sm font-semibold text-gray-800">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.New Leave Request') }}
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Leave Status Updated') }}
                                    @else
                                        {{ __('messages.New Notification') }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-600">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.By') }}
                                        {{ app()->getLocale() == 'ar' ? $notification->data['employee_name_ar'] : $notification->data['employee_name_en'] }}
                                        ({{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }})
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Your request for') }}
                                        {{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }}
                                        {{ __('messages.is now') }}
                                        {{ __('messages.' . ucfirst($notification->data['new_status'])) }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}</div>
                            </x-dropdown-link>
                        @empty
                            <div class="block px-4 py-2 text-sm text-gray-600">
                                {{ __('messages.No new notifications.') }}
                            </div>
                        @endforelse
                        @if (Auth::user()->notifications->count() > 0)
                            <x-dropdown-link href="{{ route('notifications.index') }}"
                                class="text-center text-blue-600">
                                {{ __('messages.View All Notifications') }}
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>

                {{-- User Profile Dropdown --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('messages.Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                                {{ __('messages.Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                {{-- Language Switcher (Desktop) --}}
                <div
                    class="ms-3 relative flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', 'en') }}" class="text-sm text-gray-700 underline mx-2">English</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'ar') }}" class="text-sm text-gray-700 underline mx-2">العربية</a>
                </div>
            </div>

            <!-- Hamburger Icon (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (for mobile) -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <i class="fas fa-home mr-2"></i> {{ __('messages.Dashboard') }}
            </x-responsive-nav-link>

            {{-- Employee Management --}}
            @can('view employees')
                <x-responsive-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                    {{ __('messages.Employees') }}
                </x-responsive-nav-link>
            @endcan

            {{-- Attendance Management --}}
            @can('view attendance')
                <x-responsive-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">
                    {{ __('messages.Attendance') }}
                </x-responsive-nav-link>
            @endcan

            {{-- Leave Management --}}
            @can('view leaves')
                <x-responsive-nav-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                    {{ __('messages.Leaves') }}
                </x-responsive-nav-link>
            @endcan

            {{-- Document Management --}}
            @can('view documents')
                <x-responsive-nav-link :href="route('documents.index')" :active="request()->routeIs('documents.*')">
                    {{ __('messages.Documents') }}
                </x-responsive-nav-link>
            @endcan

            {{-- Asset Management --}}
            @can('manage assets')
                <x-responsive-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                    {{ __('messages.Assets') }}
                </x-responsive-nav-link>
            @endcan

            {{-- Administration Dropdown (Mobile) --}}
            {{-- هذا الشرط يضمن ظهور الروابط فقط إذا كان للمستخدم أي من هذه الصلاحيات --}}
            @if (Auth::user()->hasAnyPermission([
                    'manage departments',
                    'manage designations',
                    'manage users and roles',
                    'manage settings',
                ]))
                <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('messages.Administration') }}
                </div>
                {{-- Department Management --}}
                @can('manage departments')
                    <x-responsive-nav-link :href="route('departments.index')">
                        <i class="fas fa-building mr-2"></i> {{ __('messages.Departments') }}
                    </x-responsive-nav-link>
                @endcan

                {{-- Designation Management --}}
                @can('manage designations')
                    <x-responsive-nav-link :href="route('designations.index')">
                        <i class="fas fa-briefcase mr-2"></i> {{ __('messages.Designations') }}
                    </x-responsive-nav-link>
                @endcan

                {{-- User & Role Management --}}
                @can('manage users and roles')
                    <x-responsive-nav-link :href="route('users.index')">
                        <i class="fas fa-user-shield mr-2"></i> {{ __('messages.User Management') }}
                    </x-responsive-nav-link>
                @endcan

                {{-- General Settings --}}
                @can('manage settings')
                    <x-responsive-nav-link :href="route('admin.settings.index')">
                        <i class="fas fa-cogs mr-2"></i> {{ __('messages.Settings') }}
                    </x-responsive-nav-link>
                @endcan
            @endif

            {{-- Reports --}}
            @can('view reports')
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                    {{ __('messages.Reports') }}
                </x-responsive-nav-link>
            @endcan
            {{-- Activity Log --}}
            @can('view activity log')
                <x-dropdown-link :href="route('activity-logs.index')">
                    <i class="fas fa-history mr-2"></i> {{ __('messages.Activity Log') }}
                </x-dropdown-link>
            @endcan
            {{-- Leave Balances (جديد) --}}
            @can('manage leave balances')
                <x-dropdown-link :href="route('leave_balances.index')">
                    <i class="fas fa-balance-scale mr-2"></i> {{ __('messages.Leave Balances') }}
                </x-dropdown-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                {{-- Responsive Notifications Icon --}}
                <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                    {{ __('messages.Notifications') }}
                    @if (Auth::user()->unreadNotifications->count() > 0)
                        <span
                            class="ms-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                            {{ Auth::user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('messages.Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                        {{ __('messages.Log Out') }}
                    </x-responsive-nav-link>
                </form>

                {{-- Language Switcher (Mobile) --}}
                <div
                    class="px-4 py-2 text-sm flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="text-gray-600 hover:text-gray-800 {{ app()->getLocale() == 'en' ? 'font-bold underline' : '' }}">English</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'ar') }}"
                        class="text-gray-600 hover:text-gray-800 {{ app()->getLocale() == 'ar' ? 'font-bold underline' : '' }}">العربية</a>
                </div>
            </div>
        </div>
    </div>
</nav>
