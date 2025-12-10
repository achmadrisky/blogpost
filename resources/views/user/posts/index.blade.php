<x-layouts.app :title="__('Post Saya')">
    <div class="p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800">
                        Post Saya
                    </h1>
                    <p class="text-pink-600 mt-2">
                        Kelola semua post yang telah Anda buat
                    </p>
                    <div class="flex items-center mt-2">
                        <span class="px-3 py-1 bg-pink-100 text-pink-700 text-sm font-medium rounded-full">
                            Penulis: {{ auth()->user()->name }}
                        </span>
                        <span class="ml-3 text-sm text-pink-500">{{ $posts->count() }} post</span>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-pink-500">Dashboard Penulis</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Stats Summary -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">Total Post</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $posts->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-green-500 font-medium">Disetujui</p>
                    <p class="text-2xl font-bold text-green-600">{{ $posts->where('status', 'approved')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-amber-500 font-medium">Menunggu</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $posts->where('status', 'pending')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-red-500 font-medium">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600">{{ $posts->where('status', 'rejected')->count() }}</p>
                </div>
            </div>
        </div>
        
        <!-- Session Messages -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-gradient-to-r from-green-100 to-green-200 border-l-4 border-green-500 rounded-r-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-green-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
        @endif
        
        <!-- Action Bar -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                <button id="filter-all" class="px-4 py-2 rounded-lg bg-pink-500 text-white text-sm font-medium">
                    Semua Post
                </button>
                <button id="filter-approved" class="px-4 py-2 rounded-lg bg-white text-green-700 border border-green-200 hover:bg-green-50 text-sm font-medium">
                    Disetujui
                </button>
                <button id="filter-pending" class="px-4 py-2 rounded-lg bg-white text-amber-700 border border-amber-200 hover:bg-amber-50 text-sm font-medium">
                    Menunggu
                </button>
                <button id="filter-rejected" class="px-4 py-2 rounded-lg bg-white text-red-700 border border-red-200 hover:bg-red-50 text-sm font-medium">
                    Ditolak
                </button>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <input type="text" id="search-posts" placeholder="Cari post..." class="pl-10 pr-4 py-2 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent">
                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <a href="{{ route('user.posts.create') }}" class="px-4 py-2 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                    </svg>
                    Post Baru
                </a>
            </div>
        </div>
        
        <!-- Posts Table/Grid -->
        @if($posts->count() > 0)
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-pink-100">
                    <thead class="bg-pink-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Judul</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Dibuat</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-pink-100" id="posts-table-body">
                        @foreach($posts as $post)
                        <tr class="post-row hover:bg-pink-50 transition-colors duration-150" data-status="{{ $post->status }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-pink-900">#{{ $post->id }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-pink-900">{{ $post->title }}</div>
                                <div class="text-xs text-pink-500 mt-1 line-clamp-2">
                                    {{ Str::limit(strip_tags($post->content), 100) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $post->status == 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $post->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $post->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $post->status == 'pending' ? 'Menunggu Validasi' : ($post->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                                </span>
                                @if($post->status == 'rejected')
                                <button class="ml-2 text-xs text-red-600 hover:text-red-800" onclick="showRejectionReason('{{ $post->id }}')">
                                    <svg class="w-4 h-4 inline" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-pink-900">{{ $post->created_at->format('d-m-Y') }}</div>
                                <div class="text-xs text-pink-500">{{ $post->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <a href="#" class="text-pink-600 hover:text-pink-800 p-1 rounded hover:bg-pink-100">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </a>
                                    @if($post->status == 'pending')
                                    <a href="#" class="text-amber-600 hover:text-amber-800 p-1 rounded hover:bg-amber-100">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                        </svg>
                                    </a>
                                    @endif
                                    <button class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-100" onclick="confirmDelete('{{ $post->id }}', '{{ $post->title }}')">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Cards -->
            <div class="md:hidden space-y-4 p-4">
                @foreach($posts as $post)
                <div class="post-card bg-white border border-pink-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200" data-status="{{ $post->status }}">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <span class="text-sm font-medium text-pink-900">#{{ $post->id }}</span>
                            <span class="ml-3 px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $post->status == 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $post->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $post->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $post->status == 'pending' ? 'Menunggu' : ($post->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                            </span>
                        </div>
                        <div class="text-xs text-pink-500">{{ $post->created_at->format('d-m-Y') }}</div>
                    </div>
                    
                    <h3 class="font-bold text-pink-800 mb-2 line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-sm text-pink-600 mb-4 line-clamp-3">
                        {{ Str::limit(strip_tags($post->content), 120) }}
                    </p>
                    
                    <div class="flex justify-between items-center pt-3 border-t border-pink-100">
                        <div class="flex space-x-2">
                            <button class="text-pink-600 hover:text-pink-800 p-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            @if($post->status == 'pending')
                            <button class="text-amber-600 hover:text-amber-800 p-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                </svg>
                            </button>
                            @endif
                            <button class="text-red-600 hover:text-red-800 p-1" onclick="confirmDelete('{{ $post->id }}', '{{ $post->title }}')">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                        @if($post->status == 'rejected')
                        <button class="text-xs text-red-600 hover:text-red-800" onclick="showRejectionReason('{{ $post->id }}')">
                            Alasan penolakan
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if($posts->hasPages())
            <div class="px-6 py-4 border-t border-pink-100">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="text-sm text-pink-500">
                        Menampilkan <span class="font-medium">{{ $posts->firstItem() }}</span> sampai <span class="font-medium">{{ $posts->lastItem() }}</span> dari <span class="font-medium">{{ $posts->total() }}</span> post
                    </div>
                    <div class="flex space-x-2">
                        @if($posts->onFirstPage())
                        <span class="px-4 py-2 rounded-lg bg-pink-100 text-pink-400 text-sm">Sebelumnya</span>
                        @else
                        <a href="{{ $posts->previousPageUrl() }}" class="px-4 py-2 rounded-lg bg-pink-50 text-pink-600 hover:bg-pink-100 text-sm transition-colors">Sebelumnya</a>
                        @endif
                        
                        @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="px-4 py-2 rounded-lg bg-pink-50 text-pink-600 hover:bg-pink-100 text-sm transition-colors">Selanjutnya</a>
                        @else
                        <span class="px-4 py-2 rounded-lg bg-pink-100 text-pink-400 text-sm">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-20 h-20 mx-auto rounded-full bg-pink-100 flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-pink-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-pink-800 mb-3">Belum ada post</h3>
                <p class="text-pink-600 mb-6">
                    Anda belum membuat post apa pun. Mulailah berbagi pemikiran dan pengalaman Anda dengan menulis post pertama!
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('user.posts.create') }}" class="px-6 py-3 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 transition-all duration-200 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org2000/svg">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                        </svg>
                        Buat Post Pertama
                    </a>
                    <a href="#" class="px-6 py-3 bg-white border border-pink-200 text-pink-700 font-medium rounded-lg hover:bg-pink-50 transition-all duration-200">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Info Panel -->
        <div class="mt-8 bg-gradient-to-r from-pink-50 to-pink-100 border border-pink-200 rounded-xl p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-pink-200 flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-pink-800 mb-2">Informasi Status Post</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <div class="w-3 h-3 rounded-full bg-amber-400 mr-3"></div>
                                <h4 class="font-bold text-amber-700">Menunggu Validasi</h4>
                            </div>
                            <p class="text-sm text-pink-700">Post Anda sedang dalam proses peninjauan oleh admin. Biasanya memakan waktu 1-2 hari kerja.</p>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <div class="w-3 h-3 rounded-full bg-green-400 mr-3"></div>
                                <h4 class="font-bold text-green-700">Disetujui</h4>
                            </div>
                            <p class="text-sm text-pink-700">Post Anda telah disetujui dan dapat dilihat oleh semua pengguna di platform.</p>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <div class="w-3 h-3 rounded-full bg-red-400 mr-3"></div>
                                <h4 class="font-bold text-red-700">Ditolak</h4>
                            </div>
                            <p class="text-sm text-pink-700">Post Anda tidak disetujui. Klik tombol info untuk melihat alasan penolakan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-8">
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-pink-600 hover:text-pink-700 font-medium">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const filterButtons = {
                'all': document.getElementById('filter-all'),
                'approved': document.getElementById('filter-approved'),
                'pending': document.getElementById('filter-pending'),
                'rejected': document.getElementById('filter-rejected')
            };
            
            const postRows = document.querySelectorAll('.post-row, .post-card');
            
            Object.keys(filterButtons).forEach(status => {
                if (filterButtons[status]) {
                    filterButtons[status].addEventListener('click', () => filterPosts(status));
                }
            });
            
            function filterPosts(status) {
                // Update active button
                Object.keys(filterButtons).forEach(key => {
                    if (filterButtons[key]) {
                        if (key === status) {
                            filterButtons[key].classList.remove('bg-white', 'border', 'text-pink-700', 'text-green-700', 'text-amber-700', 'text-red-700', 'border-pink-200', 'border-green-200', 'border-amber-200', 'border-red-200', 'hover:bg-pink-50', 'hover:bg-green-50', 'hover:bg-amber-50', 'hover:bg-red-50');
                            filterButtons[key].classList.add('bg-pink-500', 'text-white');
                        } else {
                            filterButtons[key].classList.remove('bg-pink-500', 'text-white');
                            if (key === 'all') {
                                filterButtons[key].classList.add('bg-white', 'border', 'border-pink-200', 'text-pink-700', 'hover:bg-pink-50');
                            } else if (key === 'approved') {
                                filterButtons[key].classList.add('bg-white', 'border', 'border-green-200', 'text-green-700', 'hover:bg-green-50');
                            } else if (key === 'pending') {
                                filterButtons[key].classList.add('bg-white', 'border', 'border-amber-200', 'text-amber-700', 'hover:bg-amber-50');
                            } else if (key === 'rejected') {
                                filterButtons[key].classList.add('bg-white', 'border', 'border-red-200', 'text-red-700', 'hover:bg-red-50');
                            }
                        }
                    }
                });
                
                // Filter posts
                postRows.forEach(row => {
                    if (status === 'all' || row.getAttribute('data-status') === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            // Search functionality
            const searchInput = document.getElementById('search-posts');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    
                    postRows.forEach(row => {
                        const title = row.querySelector('h3, .text-pink-900').textContent.toLowerCase();
                        const content = row.querySelector('p') ? row.querySelector('p').textContent.toLowerCase() : '';
                        
                        if (title.includes(searchTerm) || content.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
        
        function showRejectionReason(postId) {
            // In a real app, you would fetch this from the server
            const rejectionReasons = {
                '1': 'Konten mengandung informasi yang tidak akurat dan belum diverifikasi.',
                '2': 'Bahasa yang digunakan tidak sesuai dengan pedoman komunitas.',
                '3': 'Post terlalu singkat dan kurang informatif.',
                '4': 'Mengandung promosi berlebihan atau spam.',
                '5': 'Melanggar hak cipta atau menggunakan konten milik orang lain tanpa izin.'
            };
            
            const reason = rejectionReasons[postId] || 'Post ini tidak memenuhi standar kualitas konten kami. Silakan perbaiki dan kirim ulang.';
            
            document.getElementById('rejected-post-id').textContent = postId;
            document.getElementById('rejection-reason').textContent = reason;
            document.getElementById('rejection-modal').classList.remove('hidden');
        }
        
        function closeRejectionModal() {
            document.getElementById('rejection-modal').classList.add('hidden');
        }
        
        function confirmDelete(postId, postTitle) {
            if (confirm(`Apakah Anda yakin ingin menghapus post "${postTitle}"? Aksi ini tidak dapat dibatalkan.`)) {
                // In a real app, you would submit a delete form here
                alert(`Post "${postTitle}" akan dihapus.`);
            }
        }
        
        // Close modal when clicking outside
        document.getElementById('rejection-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectionModal();
            }
        });
    </script>
 

</x-layouts.app>