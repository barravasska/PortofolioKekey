<nav class="fixed w-full z-50 top-0 start-0 transition-all duration-300 bg-white/70 dark:bg-[#0F0508]/80 backdrop-blur-md border-b border-white/40 dark:border-rose-900/30 shadow-sm">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        
        <a href="{{ route('home') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
            <span class="self-center text-2xl font-extrabold whitespace-nowrap text-gray-800 dark:text-rose-100 tracking-tight transition-colors">
                Khaylany<span class="text-rose-500 dark:text-rose-400">.</span>
            </span>
        </a>

        <div class="flex items-center md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse gap-2">
            
            <button id="theme-toggle-btn" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5 mr-2 transition-transform active:scale-90">
                <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                
                <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-gray-500 dark:text-rose-300" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
            </button>

            <button data-collapse-toggle="navbar-default" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-rose-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-rose-200" aria-controls="navbar-default" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                </svg>
            </button>
        </div>

        <div class="hidden w-full md:block md:w-auto md:order-1" id="navbar-default">
            <ul class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 dark:border-gray-700 rounded-lg md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 transition-colors">
                <li><a href="{{ route('home') }}" class="block py-2 px-3 text-gray-700 dark:text-rose-100 rounded hover:bg-rose-100 dark:hover:bg-rose-900 md:hover:bg-transparent md:hover:text-rose-600 dark:md:hover:text-rose-400 md:p-0 transition">Home</a></li>
                <li><a href="{{ route('about') }}" class="block py-2 px-3 text-gray-700 dark:text-rose-100 rounded hover:bg-rose-100 dark:hover:bg-rose-900 md:hover:bg-transparent md:hover:text-rose-600 dark:md:hover:text-rose-400 md:p-0 transition">About</a></li>
                <li><a href="{{ route('projects') }}" class="block py-2 px-3 text-gray-700 dark:text-rose-100 rounded hover:bg-rose-100 dark:hover:bg-rose-900 md:hover:bg-transparent md:hover:text-rose-600 dark:md:hover:text-rose-400 md:p-0 transition">Projects</a></li>
            </ul>
        </div>
    </div>
</nav>

<script>
    var themeToggleBtn = document.getElementById('theme-toggle-btn');
    var darkIcon = document.getElementById('theme-toggle-dark-icon');
    var lightIcon = document.getElementById('theme-toggle-light-icon');

    // Set ikon awal berdasarkan mode saat ini
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        lightIcon.classList.remove('hidden');
    } else {
        darkIcon.classList.remove('hidden');
    }

    themeToggleBtn.addEventListener('click', function() {
        // Ganti ikon
        darkIcon.classList.toggle('hidden');
        lightIcon.classList.toggle('hidden');

        // Ganti Class HTML & Simpan ke LocalStorage
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    });
</script>