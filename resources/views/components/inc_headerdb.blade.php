@php
// Simple logout handling via a POST to a named route would be better in Laravel,
// but keep a small form here that can be wired to a controller later.
@endphp

<header class="top-0 left-0 right-0 bg-gradient-to-r from-sky-300 to-cyan-600 shadow-md z-50 p-4 flex items-center justify-between">
    <div class="flex items-center">
        <img src="{{ asset('assets/Logo Jaga Pontianak.svg') }}" alt="Logo" class="w-10 h-10">
        <h1 class="text-white text-xl font-bold ml-3">Dashboard</h1>
    </div>
    <div class="flex items-center space-x-4">
        <div class="relative">
            <button class="text-white text-xl">
                <i class="ti ti-bell"></i>
            </button>
            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-1.5 py-0.5 rounded-full">3</span>
        </div>
        <div class="relative">
            <button class="flex items-center text-white">
                <img src="https://ui-avatars.com/api/?name=Sigma+Team" alt="User" class="w-8 h-8 rounded-full">
                <i class="ti ti-chevron-down ml-2"></i>
            </button>
        </div>
    </div>
</header>

<i id="menuButton" class="ti ti-menu-2 text-2xl px-2 bg-red-400 rounded-md cursor-pointer fixed top-20 left-4 lg:hidden" onclick="toggleSidebar()"></i>
<div class="sidebar fixed top-0 bottom-0 left-[-300px] lg:left-0 p-2 w-64 overflow-y-auto text-center bg-gradient-to-r from-cyan-700 to-sky-300 transition-all duration-300 z-40">
    <div class="text-white text-xl">
        <div class="p-3 mt-1 flex items-center justify-between">
            <a href="{{ route('annpundung.dashboard') }}">
                <div class="flex items-center">
                    <img src="{{ asset('assets/logo.png') }}" class="w-10">
                    <h1 class="text-2xl font-semibold ml-2">Dashboard</h1>
                </div>
            </a>
            <i class="ti ti-x cursor-pointer lg:hidden" onclick="toggleSidebar()"></i>
        </div>
        <hr class="my-2">
    </div>
    <div class="p-3 mt-3 flex items-center rounded-lg px-4 duration-300 cursor-pointer bg-white  ">
        <i class="ti ti-search text-md"></i>
        <input type="text" placeholder="Search" class="text-md ml-4 w-full bg-transparent focus:outline-none">
    </div>
    <div class="p-2 mt-3 flex items-center hover:bg-cyan-700 rounded-lg px-4 duration-300 cursor-pointer">
        <i class="ti ti-report text-lg text-white"></i>
        <a href="#" class="text-md ml-4 text-white">Laporan Hari ini</a>
    </div>
    <div class="p-2 mt-3 flex items-center hover:bg-cyan-700 rounded-lg px-4 duration-300 cursor-pointer">
        <i class="ti ti-history text-lg text-white"></i>
        <a href="#" class="text-md ml-4 text-white">Histori Pelaporan</a>
    </div>
    <div class="p-2 mt-3 flex items-center hover:bg-cyan-700 rounded-lg px-4 duration-300 cursor-pointer">
        <i class="ti ti-address-book text-lg text-white"></i>
        <a href="#" class="text-md ml-4 text-white">Hasil Kontak</a>
    </div>
    <hr class="mt-2">
    <div class="p-2 mt-3 flex items-center hover:bg-cyan-700 rounded-lg px-4 duration-300 cursor-pointer">
        <form method="POST" action="{{ route('annpundung.logout') }}">
            @csrf
            <i class="ti ti-logout text-lg text-white"></i>
            <button type="submit" name="logout" class="ext-md ml-4 text-white">Logout</button>
        </form>
    </div>
</div>
