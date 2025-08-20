{{-- resources/views/layouts/navbar.blade.php --}}
<nav x-data="{ open: false }" class="bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-900 text-white px-6 py-5 shadow-lg relative flex flex-col md:flex-row md:items-center md:justify-between">
    <div class="flex items-center justify-between w-full">
        <a href="/" class="flex items-center gap-2 font-extrabold text-2xl tracking-tight text-white">
            <svg class="w-7 h-7 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" /></svg>
            SoftNovaIT
        </a>
        <!-- Hamburger Icon for Mobile -->
        <button @click="open = !open" class="md:hidden flex items-center px-3 py-2 border rounded text-blue-200 border-blue-400 focus:outline-none" aria-label="Open Menu">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>
    <ul
        :class="[
            'w-full md:w-auto text-base font-medium transition-all duration-200',
            open ? 'flex flex-col space-y-2 mt-4' : 'hidden',
            'md:flex md:flex-row md:space-y-0 md:space-x-6 md:mt-0'
        ]"
    >
    <li><a href="/" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('/') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Home</a></li>
    <li><a href="/about" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('about') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">About</a></li>
    <li><a href="/services" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('services') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Services</a></li>
    <li><a href="/portfolio" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('portfolio') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Portfolio</a></li>
    <li><a href="/team" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('team') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Team</a></li>
    <li><a href="/blog" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('blog') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Blog</a></li>
    <li><a href="/careers" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('careers') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Careers</a></li>
    <li><a href="/contact" class="transition block py-2 md:py-0 hover:text-blue-300 {{ request()->is('contact') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-7 py-3 rounded-full font-semibold shadow hover:from-indigo-600 hover:to-blue-600' : '' }}">Contact</a></li>
    </ul>
</nav>
