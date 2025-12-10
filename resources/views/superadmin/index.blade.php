<x-layouts.app :title="__('Super Admin Dashboard')">
    <div class="p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800">
                        Dashboard Super Admin
                    </h1>
                    <p class="text-pink-600 mt-2 text-lg">
                        Selamat datang, <span class="font-semibold text-pink-700">{{ auth()->user()->name }}</span>
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-pink-500">Super Admin</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-pink-400 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-pink-500 font-medium">Total Users</p>
                            <p class="text-2xl font-bold text-pink-800 mt-2">{{ number_format($totalUsers) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-pink-400 mt-4">+12% dari bulan lalu</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-pink-300 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-pink-500 font-medium">Post Menunggu Validasi</p>
                            <p class="text-2xl font-bold text-pink-800 mt-2">{{ number_format($pendingPosts) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-pink-400 mt-4">8 baru hari ini</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-pink-500 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-pink-500 font-medium">Post Terpublikasi</p>
                            <p class="text-2xl font-bold text-pink-800 mt-2">{{ number_format($publishedPosts) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-pink-400 mt-4">+5% dari bulan lalu</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Section -->
        <div class="mb-10">
            <h2 class="text-2xl font-bold text-pink-800 mb-6">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- User Management Card -->
                <a href="{{ route('super.users') }}" class="group">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-pink-800 group-hover:text-pink-600 transition-colors duration-300">Manajemen User</h3>
                                    <p class="text-pink-500 mt-1">Kelola pengguna dan akses mereka</p>
                                </div>
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-pink-100 to-pink-200 flex items-center justify-center group-hover:from-pink-200 group-hover:to-pink-300 transition-all duration-300">
                                    <svg class="w-7 h-7 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-pink-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Akses halaman manajemen user</span>
                            </div>
                        </div>
                        <div class="px-6 py-3 bg-pink-50 text-pink-700 text-sm font-medium">
                            User terbaru: 5 user belum diverifikasi
                        </div>
                    </div>
                </a>
                
                <!-- Post Validation Card -->
                <a href="{{ route('super.posts') }}" class="group">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-pink-800 group-hover:text-pink-600 transition-colors duration-300">Validasi Post</h3>
                                    <p class="text-pink-500 mt-1">Tinjau dan validasi konten blog</p>
                                </div>
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-pink-100 to-pink-200 flex items-center justify-center group-hover:from-pink-200 group-hover:to-pink-300 transition-all duration-300">
                                    <svg class="w-7 h-7 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-pink-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Akses halaman validasi post</span>
                            </div>
                        </div>
                        <div class="px-6 py-3 bg-pink-50 text-pink-700 text-sm font-medium">
                            42 post menunggu validasi
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Recent Activity Section -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-bold text-pink-800 mb-6">Aktivitas Terbaru</h2>
            <div class="space-y-4">
                <div class="flex items-start pb-4 border-b border-pink-100">
                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center mr-4 flex-shrink-0">
                        <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-pink-800"><span class="font-bold">John Doe</span> mendaftar sebagai penulis baru</p>
                        <p class="text-sm text-pink-500">10 menit yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start pb-4 border-b border-pink-100">
                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center mr-4 flex-shrink-0">
                        <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-pink-800"><span class="font-bold">Jane Smith</span> membuat post baru "Cara Membuat Blog yang Menarik"</p>
                        <p class="text-sm text-pink-500">1 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center mr-4 flex-shrink-0">
                        <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-pink-800"><span class="font-bold">Anda</span> memvalidasi post "Panduan Laravel untuk Pemula"</p>
                        <p class="text-sm text-pink-500">2 jam yang lalu</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Note -->
        <div class="mt-8 text-center text-pink-500 text-sm">
            <p>alya nur rahmadani • {{ now()->format('d F Y') }}</p>
        </div>
    </div>
</x-layouts.app>