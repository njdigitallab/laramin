<aside id="sidebar" class="fixed z-20 h-screen w-64 bg-slate-700 overflow-y-auto">
    <div class="overflow-y-auto w-full">

        <div class="pt-4 flex flex-col justify-center items-center">
            <a href="{{ route('dashboards.index') }}">
                <img class="w-20 h-auto" src="{{ asset('images/logo.png') }}" />
            </a>
            <div class="text-white pt-2 font-bold font-heading text-sm">
                {{ config('app.name') }}
            </div>
        </div>

        <ul id="menu-list" class="pt-8 px-2 font-heading">
            {{-- Users --}}
            @can('menu', 'App\Models\User')
                @include('layouts.app.menu-item', [
                    'icon' => 'fa-solid fa-users',
                    'title' => 'Users',
                    'route' => route('users.index'),
                ])
            @endcan
        </ul>
    </div>
</aside>