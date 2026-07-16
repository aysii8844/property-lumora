<nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-500">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-5 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-white">
            Lumora
        </h1>

        <div class="hidden md:flex items-center gap-10 text-white">
            <a href="#" class="hover:text-yellow-400 transition">Home</a>
            <a href="#property" class="hover:text-yellow-400 transition">Property</a>
            <a href="#facilities" class="hover:text-yellow-400 transition">Facilities</a>
            <a href="#contact" class="hover:text-yellow-400 transition">Contact</a>
            <a href="#" class="bg-yellow-500 px-6 py-3 rounded-full font-semibold text-white">
                Book Visit
            </a>
        </div>

        <button id="menu-btn" class="md:hidden text-white text-3xl">☰</button>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white px-6 py-8 shadow-xl">
        <a href="#" class="block py-3 text-slate-900">Home</a>
        <a href="#property" class="block py-3 text-slate-900">Property</a>
        <a href="#facilities" class="block py-3 text-slate-900">Facilities</a>
        <a href="#contact" class="block py-3 text-slate-900">Contact</a>
        <a href="#" class="inline-block mt-4 bg-yellow-500 text-white px-6 py-3 rounded-full">
            Book Visit
        </a>
    </div>
</nav>

<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    const nav = document.getElementById('navbar');

    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    }

    window.addEventListener('scroll', () => {
        if (window.scrollY > 80) {
            nav.classList.add('bg-white/90', 'backdrop-blur-lg', 'shadow-lg');
            nav.querySelectorAll('a, h1, button').forEach(el => {
                el.classList.remove('text-white');
                el.classList.add('text-slate-900');
            });
        } else {
            nav.classList.remove('bg-white/90', 'backdrop-blur-lg', 'shadow-lg');
            nav.querySelectorAll('a, h1, button').forEach(el => {
                el.classList.remove('text-slate-900');
                el.classList.add('text-white');
            });
        }
    });
</script>