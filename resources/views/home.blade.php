@extends('layouts.app')

@section('content')

    <div class="bg-gradient-to-b from-rose-50 via-white to-white dark:from-dark-bg dark:via-[#1F0A10] dark:to-dark-bg min-h-screen -mt-10 pt-10 px-4 transition-colors duration-500">

        <div class="container mx-auto flex flex-col-reverse md:flex-row items-center justify-between gap-8 py-10 md:py-20">
            
            <div class="w-full md:w-5/12 flex justify-center md:justify-start animate-fade-in-up">
                <div class="relative">
                    <div class="absolute -inset-4 bg-pink-200 dark:bg-rose-900/50 rounded-full opacity-30 blur-2xl animate-pulse"></div>
                    <img src="{{ asset('images/foto-profil.png') }}" 
                         alt="Foto Profil Khaylany" 
                         class="relative max-w-xs md:max-w-sm lg:max-w-md drop-shadow-2xl transform hover:scale-105 transition duration-500"
                         style="mask-image: linear-gradient(to bottom, black 85%, transparent 100%);"> 
                </div>
            </div>

            <div class="w-full md:w-7/12 text-center md:text-left space-y-6">
                
                <div class="animate-fade-in-up fade-delay-1">
                    <h2 class="text-rose-500 dark:text-rose-400 font-bold tracking-widest uppercase text-sm mb-2">Civil Engineering Portfolio</h2>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-800 dark:text-white leading-tight">
                        Halo, Saya <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-rose-500 dark:from-blue-400 dark:to-rose-300">
                            Khaylany Nizard R.
                        </span>
                    </h1>
                </div>

                <div class="text-lg text-gray-600 dark:text-gray-300 space-y-2 animate-fade-in-up fade-delay-2">  
                    <p class="font-semibold text-gray-700 dark:text-gray-200">Mahasiswa Pendidikan Teknik Bangunan</p>
                    <p>Universitas Pendidikan Indonesia</p>
                    <p class="text-sm bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-200 py-1 px-3 rounded-full inline-block mt-2 border border-rose-200 dark:border-rose-800">
                        Fokus: Structural Analysis & Construction Management
                    </p>
                </div>

                <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-4 animate-fade-in-up fade-delay-3">
                    <a href="{{ route('projects') }}" class="bg-gradient-to-r from-blue-600 to-blue-500 text-white px-8 py-3 rounded-xl font-bold hover:shadow-lg hover:shadow-blue-300 transition transform hover:-translate-y-1">
                        Lihat Portofolio
                    </a>
                    <a href="{{ route('about') }}" class="group flex items-center border-2 border-rose-200 dark:border-rose-700 text-rose-600 dark:text-rose-300 px-8 py-3 rounded-xl font-bold hover:bg-rose-50 dark:hover:bg-rose-900/20 hover:border-rose-300 transition">
                        Tentang Saya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>

                <div class="pt-8 border-t border-gray-200 dark:border-gray-800 mt-8 animate-fade-in-up fade-delay-3">
                    <h3 class="text-gray-400 dark:text-gray-500 font-semibold text-sm mb-4 uppercase tracking-wider">Software Tools</h3>
                    <div class="flex flex-wrap justify-center md:justify-start gap-6 md:gap-8 text-gray-400 dark:text-gray-500 font-bold text-xl grayscale hover:grayscale-0 transition-all duration-300">
                        <span class="hover:text-[#FF0000] hover:scale-110 transition">AutoCAD</span>
                        <span class="hover:text-[#00529B] dark:hover:text-blue-400 hover:scale-110 transition">SAP2000</span>
                        <span class="hover:text-[#000000] dark:hover:text-white hover:scale-110 transition">SketchUp</span>
                        <span class="hover:text-[#217346] dark:hover:text-green-400 hover:scale-110 transition">Ms. Project</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mx-auto mt-10 space-y-24 pb-20">
            
            <section id="about-summary" class="scroll-mt-20">
                <div class="bg-pink-50/80 dark:bg-[#15080c]/80 backdrop-blur-sm rounded-3xl p-8 md:p-12 shadow-sm border border-pink-100 dark:border-rose-900/30 hover:shadow-md transition duration-300">
                     <h3 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6 flex items-center">
                        <span class="bg-rose-500 w-2 h-8 mr-4 rounded-full"></span>
                        Sekilas Tentang Saya
                    </h3>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-lg mb-6">
                        Saya Merupakan mahasiswa aktif di kampus Universitas Pendidikan Indonesia, Fakultas Pendidikan Teknologi dan Industri dengan program studi Pendidikan Teknik Bangunan. Memiliki softskill dalam segi berkomunikasi yang baik, mudah berbaur, dan mampu bekerja sama dalam kelompok.
                    </p>
                     <a href="{{ route('about') }}" class="text-rose-600 dark:text-rose-400 font-semibold hover:text-rose-800 dark:hover:text-rose-300 hover:underline">Baca Selengkapnya di Halaman About &rarr;</a>
                </div>
            </section>

            <section id="pendidikan" class="scroll-mt-20">
                <h3 class="text-3xl font-bold text-gray-800 dark:text-white mb-8 flex items-center">
                     <span class="bg-blue-600 w-2 h-8 mr-4 rounded-full"></span>
                     Riwayat Pendidikan
                </h3>
                
                <div class="space-y-6">
                    <div class="bg-white dark:bg-dark-card border-l-4 border-blue-500 rounded-r-xl shadow-sm border-y border-r border-gray-100 dark:border-gray-800 p-6 flex flex-col md:flex-row justify-between items-start md:items-center hover:shadow-lg transition">
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-100">Universitas Pendidikan Indonesia</h4>
                            <p class="text-blue-600 dark:text-blue-400 font-semibold">S1 Pendidikan Teknik Bangunan</p>
                        </div>
                        <div class="mt-4 md:mt-0 text-gray-500 dark:text-gray-400 font-medium bg-blue-50 dark:bg-blue-900/20 px-4 py-2 rounded-lg text-sm">
                            2024 - Sekarang
                        </div>
                    </div>

                    <div class="bg-white dark:bg-dark-card border-l-4 border-rose-300 dark:border-rose-700 rounded-r-xl shadow-sm border-y border-r border-gray-100 dark:border-gray-800 p-6 flex flex-col md:flex-row justify-between items-start md:items-center hover:shadow-lg transition">
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-100">SMK Negeri 2 Kota Bandung</h4>
                            <p class="text-gray-600 dark:text-gray-400">Jurusan Teknik Komputer dan Jaringan</p>
                        </div>
                        <div class="mt-4 md:mt-0 text-gray-500 dark:text-gray-400 font-medium bg-rose-50 dark:bg-rose-900/20 px-4 py-2 rounded-lg text-sm">
                            2021 - 2024
                        </div>
                    </div>
                </div>
            </section>

            <section id="project-preview">
                 <div class="flex justify-between items-center mb-8">
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white flex items-center">
                        <span class="bg-rose-500 w-2 h-8 mr-4 rounded-full"></span>
                        Project Terbaru
                    </h3>
                     <a href="{{ route('projects') }}" class="text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800 px-4 py-2 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/30 transition">Lihat Semua Project</a>
                </div>

                @php 
                    if(!isset($homeProjects)) {
                        $homeProjects = App\Models\Project::latest()->take(2)->get(); 
                    }
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($homeProjects as $project)
                        <div class="bg-white dark:bg-dark-card p-6 rounded-xl shadow-sm border border-pink-100 dark:border-gray-800 hover:border-rose-300 dark:hover:border-rose-700 hover:shadow-md transition group">
                            <h4 class="font-bold text-xl mb-2 text-gray-800 dark:text-gray-100 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition">{{ $project->title }}</h4>
                             <p class="text-gray-600 dark:text-gray-400 mb-4 text-sm leading-relaxed">
                                {{ Str::limit($project->description, 100) }}
                            </p>
                            <a href="{{ route('projects') }}" class="text-sm text-blue-500 dark:text-blue-400 font-medium hover:underline">Detail Project &rarr;</a>
                        </div>
                    @empty
                        <p class="text-gray-500 col-span-2 text-center py-4 bg-white dark:bg-gray-800 border border-dashed border-gray-300 dark:border-gray-700 rounded">Belum ada project yang ditampilkan.</p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>

<style>
    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; }
    .fade-delay-1 { animation-delay: 0.3s; }
    .fade-delay-2 { animation-delay: 0.6s; }
    .fade-delay-3 { animation-delay: 0.9s; }
</style>

@endsection