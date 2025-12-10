<x-layouts.app :title="__('Dashboard User')">
    <div class=" p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800">
                        Dashboard User
                    </h1>
                    <p class="text-pink-600 mt-2 text-lg">
                        Selamat datang, <span class="font-semibold text-pink-700">{{ auth()->user()->name }}</span>
                    </p>
                    <div class="flex items-center mt-2">
                        <span class="px-3 py-1 bg-pink-100 text-pink-700 text-sm font-medium rounded-full">
                            Penulis Blog
                        </span>
                        <span class="ml-3 text-sm text-pink-500">Selamat menulis!</span>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-pink-500">Penulis</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Welcome Message -->
            <div class="mt-6 p-6 bg-gradient-to-r from-pink-100 to-pink-50 border border-pink-200 rounded-xl">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-pink-800 mb-2">Selamat datang di Blog Platform!</h3>
                        <p class="text-pink-700">
                            Bagikan pemikiran, pengalaman, dan pengetahuan Anda melalui tulisan. 
                            Post Anda akan melalui proses validasi oleh admin sebelum dipublikasikan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-pink-800 mb-6">Aksi Cepat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- My Posts Card -->
                <a href="{{ route('user.posts') }}" class="group">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-pink-800 group-hover:text-pink-600 transition-colors duration-300">Post Saya</h3>
                                    <p class="text-pink-500 mt-1">Kelola semua post yang telah Anda buat</p>
                                </div>
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-pink-100 to-pink-200 flex items-center justify-center group-hover:from-pink-200 group-hover:to-pink-300 transition-all duration-300">
                                    <svg class="w-7 h-7 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-pink-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Lihat dan kelola semua post Anda</span>
                            </div>
                        </div>
                        <div class="px-6 py-3 bg-pink-50 text-pink-700 text-sm font-medium">
                            24 post • 2 menunggu validasi
                        </div>
                    </div>
                </a>
                
                <!-- Create New Post Card -->
                <a href="{{ route('user.posts.create') }}" class="group">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-pink-800 group-hover:text-pink-600 transition-colors duration-300">Buat Post Baru</h3>
                                    <p class="text-pink-500 mt-1">Bagikan ide dan pemikiran Anda</p>
                                </div>
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-pink-100 to-pink-200 flex items-center justify-center group-hover:from-pink-200 group-hover:to-pink-300 transition-all duration-300">
                                    <svg class="w-7 h-7 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-pink-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Mulai menulis post baru</span>
                            </div>
                        </div>
                        <div class="px-6 py-3 bg-pink-50 text-pink-700 text-sm font-medium">
                            Post baru akan melalui proses validasi
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Recent Activity & Drafts -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Posts -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-pink-800">Post Terbaru Anda</h2>
                        <a href="{{ route('user.posts') }}" class="text-pink-600 hover:text-pink-700 font-medium text-sm flex items-center">
                            Lihat semua
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-start p-4 border border-pink-100 rounded-xl hover:bg-pink-50 transition-colors duration-200">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-pink-800">Tips Menulis Konten Berkualitas</h4>
                                <p class="text-sm text-pink-600 mt-1">Dipublikasikan • 128 dilihat • 12 likes</p>
                                <div class="flex items-center mt-2">
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">Disetujui</span>
                                    <span class="text-xs text-pink-500 ml-3">2 hari yang lalu</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-4 border border-pink-100 rounded-xl hover:bg-pink-50 transition-colors duration-200">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-pink-800">Panduan Laravel untuk Pemula</h4>
                                <p class="text-sm text-pink-600 mt-1">Dalam proses validasi oleh admin</p>
                                <div class="flex items-center mt-2">
                                    <span class="text-xs px-2 py-1 bg-amber-100 text-amber-800 rounded-full">Menunggu</span>
                                    <span class="text-xs text-pink-500 ml-3">5 jam yang lalu</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-4 border border-pink-100 rounded-xl hover:bg-pink-50 transition-colors duration-200">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-pink-800">Membangun Aplikasi dengan Vue.js</h4>
                                <p class="text-sm text-pink-600 mt-1">Dipublikasikan • 245 dilihat • 24 likes</p>
                                <div class="flex items-center mt-2">
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">Disetujui</span>
                                    <span class="text-xs text-pink-500 ml-3">1 minggu yang lalu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-pink-100">
                        <a href="{{ route('user.posts.create') }}" class="inline-flex items-center justify-center w-full px-4 py-3 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                            </svg>
                            Buat Post Baru
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Quick Tips & Stats -->
            <div class="space-y-6">
                <!-- Quick Tips -->
                <div class="bg-gradient-to-r from-pink-500 to-pink-600 rounded-xl shadow-md p-6 text-white">
                    <h3 class="text-xl font-bold mb-4">Tips Menulis</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-white/20 flex items-center justify-center mr-3 mt-0.5">
                                <span class="text-xs font-bold">1</span>
                            </div>
                            <p class="text-sm opacity-90">Gunakan judul yang menarik perhatian pembaca</p>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-white/20 flex items-center justify-center mr-3 mt-0.5">
                                <span class="text-xs font-bold">2</span>
                            </div>
                            <p class="text-sm opacity-90">Periksa tata bahasa sebelum mengirim</p>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-white/20 flex items-center justify-center mr-3 mt-0.5">
                                <span class="text-xs font-bold">3</span>
                            </div>
                            <p class="text-sm opacity-90">Tambahkan gambar untuk meningkatkan kualitas</p>
                        </div>
                    </div>
                </div>
                
                <!-- Writing Stats -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-xl font-bold text-pink-800 mb-4">Statistik Menulis</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm text-pink-600 mb-1">
                                <span>Post Disetujui</span>
                                <span class="font-bold text-pink-800">75%</span>
                            </div>
                            <div class="w-full bg-pink-100 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between text-sm text-pink-600 mb-1">
                                <span>Rata-rata Views</span>
                                <span class="font-bold text-pink-800">45/post</span>
                            </div>
                            <div class="w-full bg-pink-100 rounded-full h-2">
                                <div class="bg-pink-500 h-2 rounded-full" style="width: 60%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between text-sm text-pink-600 mb-1">
                                <span>Aktivitas Bulan Ini</span>
                                <span class="font-bold text-pink-800">3 post</span>
                            </div>
                            <div class="w-full bg-pink-100 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: 30%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-pink-100">
                        <div class="text-center">
                            <p class="text-sm text-pink-600">Teruslah menulis dan berbagi!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Note -->
        <div class="mt-8 text-center text-pink-500 text-sm">
            <p>alya nur rahmadani • {{ now()->format('d F Y') }} • Teruslah berbagi inspirasi!</p>
        </div>
    </div>
</x-layouts.app>