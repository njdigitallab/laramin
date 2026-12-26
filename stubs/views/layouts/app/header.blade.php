<header id="header" class="fixed w-full flex justify-between items-center bg-white border-b border-slate-300 h-16">

    {{-- Left Content --}}
    <div class="flex items-center pl-6">
        {{-- Menu Toggler --}}
        <div id="menu-toggler" class="cursor-pointer">
            <i class="fa-solid fa-bars text-blue-500 hover:text-blue-700 text-4xl"></i>
        </div>
    </div>

    {{-- Right Content --}}
    <div id="header-user-profile" class="relative ml-4 pr-6 text-slate-500 hover:text-slate-700 cursor-pointer">
        {{-- Username --}}
        <div class="flex items-center">
            <div class="w-10 h-10 flex justify-center items-center bg-blue-500 text-white font-bold rounded-full">
                {{-- {{ strtoupper(Auth::user()->initials()) }} J.D --}}
            </div>
            <div class="pl-2 pr-2 font-heading">
                {{-- {{ Auth::user()->name() }} Username --}}
            </div>
            <i class="fa-solid fa-caret-down"></i>
        </div>
        
        {{-- Dropdown --}}
        <div id="header-user-profile-dropdown" class="absolute hidden pt-2 w-48 right-6">
            <div class="flex flex-col border border-gray-200 w-48 rounded font-heading">
                <a href="#" class="px-2 py-1 bg-white hover:bg-gray-100 border-b border-gray-200">
                    Edit Profile
                </a>
                <a href="#" class="px-2 py-1 bg-white hover:bg-gray-100" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form method="POST" id="logout-form" action="{{ route('logout') }}">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</header>