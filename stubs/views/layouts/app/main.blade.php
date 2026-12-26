<main id="main" class="flex flex-col flex-grow mt-24">
    <div class="flex items-center justify-between flex-wrap px-6">
        {{-- Page Title --}}
        <div id="page-title" class="text-4xl text-slate-700 font-bold font-heading">
            @yield('page-title')
        </div>

        {{-- Page Top Right Content --}}
        <div class="pl-4">
            @yield('page-top-right-content')
        </div>
    </div>

    {{-- Page Content --}}
    <div class="px-6 pt-6 pb-8">
        @yield('content')
    </div>
</main>
