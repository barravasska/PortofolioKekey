@extends('layouts.app')

@section('content')
    <div class="bg-gradient-to-b from-rose-50 via-white to-white dark:from-dark-bg dark:via-[#1F0A10] dark:to-dark-bg min-h-screen -mt-10 pt-10 px-4 transition-colors duration-500">
        
        <div class="container mx-auto py-10 md:py-20">
            
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-rose-500 dark:text-rose-400 font-bold tracking-widest uppercase text-sm mb-2">Portofolio & Karya</h2>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 dark:text-white">
                    Project <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-rose-500 dark:from-blue-400 dark:to-rose-300">Terbaru</span>
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-4 max-w-2xl mx-auto">
                    Kumpulan tugas besar, perancangan struktur, dan estimasi biaya yang telah saya kerjakan selama masa studi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 animate-fade-in-up fade-delay-1">
                
                @foreach($projects as $project)
                    <div class="group bg-white dark:bg-dark-card rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-800 transition-all duration-300 transform hover:-translate-y-2">
                        
                        <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 flex items-center justify-center group-hover:from-rose-50 group-hover:to-pink-100 dark:group-hover:from-rose-900/20 dark:group-hover:to-purple-900/20 transition-colors duration-500">
                            <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 group-hover:text-rose-400 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>

                        <div class="p-6">
                            <div class="flex gap-2 mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 px-2 py-1 rounded">
                                    Engineering
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">
                                {{ $project->title }}
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed mb-6 line-clamp-3">
                                {{ $project->description }}
                            </p>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                                @if($project->link)
                                    <a href="{{ $project->link }}" target="_blank" class="flex items-center text-sm font-bold text-rose-600 dark:text-rose-400 hover:text-rose-800 dark:hover:text-rose-200 transition">
                                        Lihat Dokumen
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400 italic">Dokumen Privat</span>
                                @endif
                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

            @if($projects->isEmpty())
                <div class="text-center py-20 bg-white dark:bg-dark-card rounded-3xl border border-dashed border-gray-300 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada project yang diupload.</p>
                </div>
            @endif

        </div>
    </div>

    <style>
        @keyframes fadeInUp {
          0% { opacity: 0; transform: translateY(30px); }
          100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; }
        .fade-delay-1 { animation-delay: 0.3s; }
    </style>
@endsection