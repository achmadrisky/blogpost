
<x-layouts.app :title="__('Admin Dashboard')">
    <div class="min-h-screen p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800">
                        Dashboard Admin
                    </h1>
                    <p class="text-pink-600 mt-2 text-lg">
                        Selamat datang, <span class="font-semibold text-pink-700">{{ auth()->user()->name }}</span>
                    </p>
                    <div class="flex items-center mt-2">
                        <span class="px-3 py-1 bg-pink-100 text-pink-700 text-sm font-medium rounded-full">
                            Admin
                        </span>
                        <span class="ml-3 text-sm text-pink-500">Role: Content Moderator</span>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-pink-500">Admin Panel</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-pink-400 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-pink-500 font-medium">Post Menunggu Validasi</p>
                            <p class="text-2xl font-bold text-pink-800 mt-2">{{ number_format($pendingPosts) }}<p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-pink-400 mt-4">8 baru hari ini</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-400 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-green-500 font-medium">Post Disetujui</p>
                            <p class="text-2xl font-bold text-green-800 mt-2">{{ number_format($approvedPosts) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-green-400 mt-4">+32 minggu ini</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-amber-400 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-amber-500 font-medium">Post Ditolak</p>
                            <p class="text-2xl font-bold text-amber-800 mt-2">{{ number_format($rejectedPosts) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-amber-400 mt-4">3 minggu ini</p>
                </div>
            </div>
        </div>
        
        <!-- Main Content Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Quick Actions Card -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-pink-800 mb-6">Quick Actions</h2>
                    
                    <!-- Validasi Post Card -->
                    <a href="{{ route('admin.posts') }}" class="group block">
                        <div class="bg-gradient-to-r from-pink-50 to-white border border-pink-100 rounded-xl p-6 hover:from-pink-100 hover:to-white hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-pink-200 to-pink-300 flex items-center justify-center group-hover:from-pink-300 group-hover:to-pink-400 transition-all duration-300">
                                        <svg class="w-7 h-7 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-6">
                                        <h3 class="text-xl font-bold text-pink-800 group-hover:text-pink-600 transition-colors duration-300">Validasi Post</h3>
                                        <p class="text-pink-500 mt-1">Tinjau dan validasi konten blog</p>
                                    </div>
                                </div>
                                <svg class="w-6 h-6 text-pink-400 group-hover:text-pink-600 transform group-hover:translate-x-1 transition-all duration-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="mt-4 flex items-center text-sm text-pink-600">
                                <div class="flex items-center mr-6">
                                    <div class="w-3 h-3 rounded-full bg-amber-400 mr-2"></div>
                                    <span>42 menunggu validasi</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-green-400 mr-2"></div>
                                    <span>8 baru hari ini</span>
                                </div>
                            </div>
                        </div>
                    </a>
                    
                    <!-- Additional Admin Features (Placeholder) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                        <div class="bg-pink-50 border border-pink-100 rounded-xl p-5 hover:bg-pink-100 transition-colors duration-300">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-pink-200 flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-pink-800">Pengaturan Konten</h4>
                                    <p class="text-sm text-pink-500">Kelola kategori dan tag</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-pink-50 border border-pink-100 rounded-xl p-5 hover:bg-pink-100 transition-colors duration-300">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-pink-200 flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-pink-800">Komentar</h4>
                                    <p class="text-sm text-pink-500">Moderasi komentar user</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity & Info Panel -->
            <div class="space-y-8">
                <!-- Recent Activity -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-pink-800 mb-6">Aktivitas Terbaru</h2>
                    <div class="space-y-4">
                        <div class="flex items-start pb-4 border-b border-pink-100">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-pink-800">Anda menyetujui post <span class="font-bold">"Tips Laravel untuk Pemula"</span></p>
                                <p class="text-sm text-pink-500">10 menit yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-start pb-4 border-b border-pink-100">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-pink-800">Anda menolak post <span class="font-bold">"Review Produk X"</span></p>
                                <p class="text-sm text-pink-500">1 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-pink-800"><span class="font-bold">Jane Smith</span> membuat post baru</p>
                                <p class="text-sm text-pink-500">3 jam yang lalu</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-pink-100">
                        <a href="#" class="flex items-center justify-center text-pink-600 hover:text-pink-700 font-medium">
                            <span>Lihat semua aktivitas</span>
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                </div>                
            </div>
        </div>
        
     
        </div>
        
        <!-- Footer Note -->
        <div class="mt-8 text-center text-pink-500 text-sm">
            <p>alya nur rahmadani • {{ now()->format('d F Y') }} • Sesi aktif</p>
        </div>
    </div>
</x-layouts.app>