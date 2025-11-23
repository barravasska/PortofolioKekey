@extends('layouts.app')

@section('content')
    <div class="bg-gradient-to-b from-rose-50 via-white to-white dark:from-dark-bg dark:via-[#1F0A10] dark:to-dark-bg min-h-screen -mt-10 pt-10 px-4 transition-colors duration-500">
        
        <div class="container mx-auto py-10 md:py-20 max-w-4xl">
            
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-rose-500 dark:text-rose-400 font-bold tracking-widest uppercase text-sm mb-2">Profil Lengkap</h2>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 dark:text-white">
                    Tentang <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-rose-500 dark:from-blue-400 dark:to-rose-300">Saya</span>
                </h1>
                <div class="w-20 h-1.5 bg-rose-500 mx-auto mt-4 rounded-full opacity-80"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 animate-fade-in-up fade-delay-1">
                
                <div class="md:col-span-1">
                    <div class="bg-white dark:bg-dark-card p-6 rounded-2xl shadow-sm border border-rose-100 dark:border-gray-800 sticky top-24">
                        <div class="w-full aspect-square bg-gray-200 rounded-xl overflow-hidden mb-4 relative">
                             <img src="{{ asset('images/foto-profil.png') }}" class="w-full h-full object-cover" alt="Khaylany">
                        </div>
                        <h3 class="font-bold text-xl text-gray-800 dark:text-white">Khaylany Nizard R.</h3>
                        <p class="text-rose-600 dark:text-rose-400 text-sm font-medium mb-4">Civil Engineering Student</p>
                        
                        <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Bandung, Indonesia</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>khaylany30@upi.edu</span> </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                <span>Univ. Pendidikan Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-8">
                    
                    <div class="prose prose-lg dark:prose-invert text-gray-700 dark:text-gray-300 leading-relaxed">
                        <p>
                            Saat ini saya sedang menempuh pendidikan sebagai mahasiswa aktif program studi <strong>Pendidikan Teknik Bangunan di Fakultas Pendidikan Teknologi dan Industri, Universitas Pendidikan Indonesia.</strong> Di tengah kesibukan akademis mendalami ilmu rekayasa konstruksi, saya menyadari bahwa keberhasilan sebuah proyek tidak hanya bergantung pada perhitungan teknis, melainkan juga pada manajemen sumber daya manusia yang handal; oleh karena itu, saya secara konsisten mengasah soft skill saya, khususnya dalam kemampuan berkomunikasi dan beradaptasi. Saya dikenal sebagai pribadi yang mudah berbaur di lingkungan baru dan sangat menjunjung tinggi nilai kerjasama tim, karena saya percaya bahwa sinergi yang solid adalah pondasi utama dalam menyelesaikan tantangan pekerjaan secara efektif dan efisien.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                            <span class="bg-rose-500 w-1.5 h-6 mr-3 rounded-full"></span>
                            Keahlian Teknis
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-white dark:bg-dark-card p-4 rounded-xl border border-rose-100 dark:border-gray-800 hover:border-rose-300 transition">
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-200 font-semibold">AutoCAD 2D/3D</span>
                                    <span class="text-rose-500 font-bold">Advanced</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                    <div class="bg-rose-500 h-2 rounded-full" style="width: 85%"></div>
                                </div>
                            </div>
                            <div class="bg-white dark:bg-dark-card p-4 rounded-xl border border-rose-100 dark:border-gray-800 hover:border-rose-300 transition">
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-200 font-semibold">SAP2000</span>
                                    <span class="text-blue-500 font-bold">Intermediate</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: 70%"></div>
                                </div>
                            </div>
                            <div class="bg-white dark:bg-dark-card p-4 rounded-xl border border-rose-100 dark:border-gray-800 hover:border-rose-300 transition">
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-200 font-semibold">SketchUp + Vray</span>
                                    <span class="text-yellow-500 font-bold">Advanced</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                    <div class="bg-yellow-500 h-2 rounded-full" style="width: 80%"></div>
                                </div>
                            </div>
                             <div class="bg-white dark:bg-dark-card p-4 rounded-xl border border-rose-100 dark:border-gray-800 hover:border-rose-300 transition">
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-200 font-semibold">Ms. Project / RAB</span>
                                    <span class="text-green-600 font-bold">Intermediate</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                            <span class="bg-blue-600 w-1.5 h-6 mr-3 rounded-full"></span>
                            Soft Skills
                        </h3>
                        <div class="flex flex-wrap gap-3">
                            <span class="px-4 py-2 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-semibold">Public Speaking</span>
                            <span class="px-4 py-2 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-semibold">Team Leadership</span>
                            <span class="px-4 py-2 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-semibold">Problem Solving</span>
                            <span class="px-4 py-2 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-semibold">Time Management</span>
                            <span class="px-4 py-2 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-semibold">Teamwork</span>
                        </div>
                    </div>

                </div>
            </div>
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