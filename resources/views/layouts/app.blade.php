<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Khaylany</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class', // Wajib biar tombol dark mode jalan
            theme: {
                extend: {
                    colors: {
                        'dark-bg': '#0F0508', 
                        'dark-card': '#1A0B10',
                    },
                    animation: {
                        "shimmer": "shimmer 2s linear infinite",
                        "marquee": "marquee 20s linear infinite",
                        "fade-in-up": "fadeInUp 0.8s ease-out forwards",
                    },
                    keyframes: {
                        shimmer: {
                            from: { backgroundPosition: "0 0" },
                            to: { backgroundPosition: "-200% 0" },
                        },
                        marquee: {
                            from: { transform: "translateX(0)" },
                            to: { transform: "translateX(calc(-100% - 1rem))" },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    },
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-dark-bg text-gray-900 dark:text-rose-50 font-sans leading-normal tracking-normal antialiased transition-colors duration-500">
    
    @include('partials.navbar')

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="bg-white dark:bg-dark-card border-t border-gray-200 dark:border-gray-800 text-center p-6 mt-0 z-10 relative transition-colors duration-500">
        <p class="text-gray-500 dark:text-gray-400 text-sm">&copy; {{ date('Y') }} Khaylany Nizard R.</p>
    </footer>
    
    <script>
        const html = document.querySelector('html');
        const toggleBtn = document.getElementById('theme-toggle');
        
        // Cek local storage (agar pilihan user tersimpan meski di-refresh)
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }
    </script>

</body>
</html>