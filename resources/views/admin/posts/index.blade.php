<x-layouts.app :title="__('Validasi Post - Admin')">
    <div class=" p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800 mb-2">
                        Validasi Post
                    </h1>
                    <p class="text-pink-600">
                        Tinjau dan validasi konten post sebelum dipublikasikan
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-pink-500">Admin</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->name }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Stats Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">Total Post</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $posts->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-amber-500 font-medium">Menunggu Validasi</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $posts->where('status', 'pending')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-green-500 font-medium">Diproses Hari Ini</p>
                    <p class="text-2xl font-bold text-green-600">0</p>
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
        
        @if(session('error'))
        <div class="mb-6 p-4 bg-gradient-to-r from-red-100 to-red-200 border-l-4 border-red-500 rounded-r-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-red-800 font-medium">{{ session('error') }}</p>
            </div>
        </div>
        @endif
        
        <!-- Action Bar -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                <button id="filter-all" class="px-4 py-2 rounded-lg bg-pink-500 text-white text-sm font-medium">
                    Semua Post
                </button>
                <button id="filter-pending" class="px-4 py-2 rounded-lg bg-white text-amber-700 border border-amber-200 hover:bg-amber-50 text-sm font-medium">
                    Menunggu Validasi
                </button>
                <button id="filter-approved" class="px-4 py-2 rounded-lg bg-white text-green-700 border border-green-200 hover:bg-green-50 text-sm font-medium">
                    Disetujui
                </button>
            </div>
            
            <div class="relative w-full md:w-auto">
                <input type="text" id="search-posts" placeholder="Cari post..." class="w-full pl-10 pr-4 py-2 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent">
                <svg class="absolute left-3 top-2.5 w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>
        
        <!-- Posts Grid/Table -->
        @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 post-card" data-status="{{ $post->status }}">
                <!-- Post Header -->
                <div class="px-6 py-4 border-b border-pink-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-medium px-2 py-1 rounded-full 
                                {{ $post->status == 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $post->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $post->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $post->status == 'pending' ? 'Menunggu' : ($post->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                            </span>
                            <div class="mt-2 flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-200 to-pink-300 flex items-center justify-center text-pink-700 font-bold text-xs">
                                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-pink-900">{{ $post->user->name }}</p>
                                    <p class="text-xs text-pink-500">{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-pink-900">#{{ $post->id }}</span>
                    </div>
                </div>
                
                <!-- Post Content -->
                <div class="px-6 py-4">
                    <h3 class="text-lg font-bold text-pink-800 mb-2 line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-pink-600 text-sm line-clamp-3 mb-4">
                        {{ Str::limit(strip_tags($post->content), 150) }}
                    </p>
                    
                    <!-- Read More Toggle -->
                    <button class="text-pink-500 hover:text-pink-700 text-sm font-medium flex items-center mb-4 read-more-btn" data-post-id="{{ $post->id }}">
                        <span>Baca selengkapnya</span>
                        <svg class="w-4 h-4 ml-1 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    
                    <!-- Full Content (Hidden) -->
                    <div id="full-content-{{ $post->id }}" class="hidden mt-4 p-4 bg-pink-50 rounded-lg text-sm text-pink-700">
                        <div class="prose prose-sm max-w-none">
                            {!! strip_tags($post->content) !!}
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="px-6 py-4 bg-pink-50">
                    @if($post->status == 'pending')
                    <div class="flex flex-col space-y-3">
                        <form action="{{ route('admin.posts.approve', $post->id) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-green-300 transition-all duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Setujui Post
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.posts.reject', $post->id) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-lg hover:from-red-600 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-red-300 transition-all duration-200 flex items-center justify-center" onclick="return confirm('Apakah Anda yakin ingin menolak post ini?')">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                Tolak Post
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="text-center py-2">
                        <p class="text-sm text-pink-600 font-medium">
                            @if($post->status == 'approved')
                            <span class="flex items-center justify-center text-green-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Post sudah disetujui
                            </span>
                            @elseif($post->status == 'rejected')
                            <span class="flex items-center justify-center text-red-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                Post sudah ditolak
                            </span>
                            @endif
                        </p>
                        <p class="text-xs text-pink-500 mt-1">
                            Diperiksa {{ $post->updated_at->diffForHumans() }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-20 h-20 mx-auto rounded-full bg-pink-100 flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-pink-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-pink-800 mb-3">Tidak ada post untuk divalidasi</h3>
                <p class="text-pink-600 mb-6">
                    Semua post telah diproses atau belum ada post baru yang memerlukan validasi.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button id="reset-filters" class="px-6 py-3 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 transition-all duration-200">
                        Reset Filter
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 bg-white border border-pink-200 text-pink-700 font-medium rounded-lg hover:bg-pink-50 transition-all duration-200">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="mt-8 bg-white rounded-xl shadow p-6">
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
        
        <!-- Info Panel -->
        <div class="mt-8 bg-gradient-to-r from-pink-50 to-pink-100 border border-pink-200 rounded-xl p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-pink-200 flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-pink-800 mb-2">Panduan Validasi Post</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-green-700">Setujui jika:</h4>
                            </div>
                            <ul class="text-sm text-pink-700 space-y-1 pl-11">
                                <li>• Konten sesuai dengan topik</li>
                                <li>• Tidak mengandung konten sensitif</li>
                                <li>• Bahasa yang digunakan sopan</li>
                                <li>• Tidak melanggar hak cipta</li>
                            </ul>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-red-700">Tolak jika:</h4>
                            </div>
                            <ul class="text-sm text-pink-700 space-y-1 pl-11">
                                <li>• Mengandung konten tidak pantas</li>
                                <li>• Melanggar hak cipta</li>
                                <li>• Berisi spam atau promosi berlebihan</li>
                                <li>• Bahasa kasar atau ofensif</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Read more functionality
            document.querySelectorAll('.read-more-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const postId = this.getAttribute('data-post-id');
                    const contentDiv = document.getElementById(`full-content-${postId}`);
                    const icon = this.querySelector('svg');
                    
                    if (contentDiv.classList.contains('hidden')) {
                        contentDiv.classList.remove('hidden');
                        this.innerHTML = '<span>Sembunyikan</span><svg class="w-4 h-4 ml-1 rotate-180" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
                        icon.classList.add('rotate-180');
                    } else {
                        contentDiv.classList.add('hidden');
                        this.innerHTML = '<span>Baca selengkapnya</span><svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
                        icon.classList.remove('rotate-180');
                    }
                });
            });
            
            // Filter functionality
            const filterAllBtn = document.getElementById('filter-all');
            const filterPendingBtn = document.getElementById('filter-pending');
            const filterApprovedBtn = document.getElementById('filter-approved');
            const postCards = document.querySelectorAll('.post-card');
            const resetFiltersBtn = document.getElementById('reset-filters');
            
            if (filterAllBtn) {
                filterAllBtn.addEventListener('click', () => filterPosts('all'));
                filterPendingBtn.addEventListener('click', () => filterPosts('pending'));
                filterApprovedBtn.addEventListener('click', () => filterPosts('approved'));
                
                if (resetFiltersBtn) {
                    resetFiltersBtn.addEventListener('click', () => filterPosts('all'));
                }
            }
            
            function filterPosts(status) {
                // Update active button
                [filterAllBtn, filterPendingBtn, filterApprovedBtn].forEach(btn => {
                    if (btn.id === `filter-${status}`) {
                        btn.classList.remove('bg-white', 'border', 'text-pink-700', 'text-amber-700', 'text-green-700', 'border-pink-200', 'border-amber-200', 'border-green-200', 'hover:bg-pink-50', 'hover:bg-amber-50', 'hover:bg-green-50');
                        btn.classList.add('bg-pink-500', 'text-white');
                    } else {
                        btn.classList.remove('bg-pink-500', 'text-white');
                        if (btn.id === 'filter-all') {
                            btn.classList.add('bg-white', 'border', 'border-pink-200', 'text-pink-700', 'hover:bg-pink-50');
                        } else if (btn.id === 'filter-pending') {
                            btn.classList.add('bg-white', 'border', 'border-amber-200', 'text-amber-700', 'hover:bg-amber-50');
                        } else if (btn.id === 'filter-approved') {
                            btn.classList.add('bg-white', 'border', 'border-green-200', 'text-green-700', 'hover:bg-green-50');
                        }
                    }
                });
                
                // Filter cards
                postCards.forEach(card => {
                    if (status === 'all' || card.getAttribute('data-status') === status) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
            
            // Search functionality
            const searchInput = document.getElementById('search-posts');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    
                    postCards.forEach(card => {
                        const title = card.querySelector('h3').textContent.toLowerCase();
                        const content = card.querySelector('p').textContent.toLowerCase();
                        const author = card.querySelector('.text-pink-900').textContent.toLowerCase();
                        
                        if (title.includes(searchTerm) || content.includes(searchTerm) || author.includes(searchTerm)) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
    
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .rotate-180 {
            transform: rotate(180deg);
        }
        
        .prose {
            color: #374151;
        }
        
        .prose p {
            margin-top: 0.75em;
            margin-bottom: 0.75em;
        }
    </style>
</x-layouts.app>