<x-layouts.app :title="__('Validasi Post')">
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
                        <p class="text-sm text-pink-500">Super Admin</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->name }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Status Summary -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">Total Post</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $posts->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-amber-500 font-medium">Menunggu</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $posts->where('status', 'pending')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-green-500 font-medium">Disetujui</p>
                    <p class="text-2xl font-bold text-green-600">{{ $posts->where('status', 'approved')->count() }}</p>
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
        
        <!-- Filter Tabs -->
        <div class="mb-6 flex flex-wrap gap-2">
            <a href="?status=all" class="px-4 py-2 rounded-lg {{ request('status', 'all') == 'all' ? 'bg-pink-500 text-white' : 'bg-white text-pink-700 border border-pink-200 hover:bg-pink-50' }}">
                Semua ({{ $posts->count() }})
            </a>
            <a href="?status=pending" class="px-4 py-2 rounded-lg {{ request('status') == 'pending' ? 'bg-amber-500 text-white' : 'bg-white text-amber-700 border border-amber-200 hover:bg-amber-50' }}">
                Menunggu ({{ $posts->where('status', 'pending')->count() }})
            </a>
            <a href="?status=approved" class="px-4 py-2 rounded-lg {{ request('status') == 'approved' ? 'bg-green-500 text-white' : 'bg-white text-green-700 border border-green-200 hover:bg-green-50' }}">
                Disetujui ({{ $posts->where('status', 'approved')->count() }})
            </a>
            <a href="?status=rejected" class="px-4 py-2 rounded-lg {{ request('status') == 'rejected' ? 'bg-red-500 text-white' : 'bg-white text-red-700 border border-red-200 hover:bg-red-50' }}">
                Ditolak ({{ $posts->where('status', 'rejected')->count() }})
            </a>
        </div>
        
        <!-- Posts Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-pink-100 flex justify-between items-center">
                <h2 class="text-xl font-bold text-pink-800">Daftar Post</h2>
                <div class="flex items-center space-x-2">
                    <div class="relative">
                        <input type="text" placeholder="Cari post..." class="pl-10 pr-4 py-2 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent">
                        <svg class="absolute left-3 top-2.5 w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-pink-100">
                    <thead class="bg-pink-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Judul</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Isi</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Pembuat</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-pink-100">
                        @forelse($posts as $post)
                        <tr class="hover:bg-pink-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-pink-900">#{{ $post->id }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-pink-900">{{ $post->title }}</div>
                                <div class="text-xs text-pink-500 mt-1">
                                    {{ $post->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-pink-800 line-clamp-2">{{ Str::limit(strip_tags($post->content), 100) }}</div>
                                <a href="#" class="text-xs text-pink-600 hover:text-pink-700 font-medium mt-1 inline-block" onclick="event.preventDefault(); document.getElementById('view-content-{{ $post->id }}').classList.toggle('hidden')">
                                    Lihat lebih banyak
                                </a>
                                <div id="view-content-{{ $post->id }}" class="hidden mt-2 p-3 bg-pink-50 rounded-lg text-sm text-pink-700">
                                    {{ strip_tags($post->content) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gradient-to-r from-pink-200 to-pink-300 flex items-center justify-center text-pink-700 font-bold text-xs">
                                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-pink-900">{{ $post->user->name }}</div>
                                        <div class="text-xs text-pink-500">{{ $post->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $post->status == 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $post->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $post->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $post->status == 'pending' ? 'Menunggu' : ($post->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col space-y-2">
                                    @if($post->status == 'pending')
                                    <form action="{{ route('super.posts.approve', $post->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm font-medium rounded-lg hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-green-300 transition-all duration-200 flex items-center justify-center">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Setujui
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('super.posts.reject', $post->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-medium rounded-lg hover:from-red-600 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-red-300 transition-all duration-200 flex items-center justify-center" onclick="return confirm('Apakah Anda yakin ingin menolak post ini?')">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            Tolak
                                        </button>
                                    </form>
                                    @else
                                    <div class="text-center">
                                        <span class="text-sm text-pink-500 italic">Tidak ada aksi</span>
                                        @if($post->status == 'approved')
                                        <div class="text-xs text-green-600 mt-1">✓ Post sudah disetujui</div>
                                        @elseif($post->status == 'rejected')
                                        <div class="text-xs text-red-600 mt-1">✗ Post sudah ditolak</div>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-16 h-16 text-pink-300 mb-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                    <p class="text-lg text-pink-700 font-medium">Tidak ada post untuk divalidasi</p>
                                    <p class="text-pink-500 mt-1">Semua post telah diproses atau belum ada post baru</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($posts->hasPages())
            <div class="px-6 py-4 border-t border-pink-100">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-pink-500">
                        Menampilkan <span class="font-medium">{{ $posts->firstItem() }}</span> sampai <span class="font-medium">{{ $posts->lastItem() }}</span> dari <span class="font-medium">{{ $posts->total() }}</span> hasil
                    </div>
                    <div class="flex space-x-2">
                        @if($posts->onFirstPage())
                        <span class="px-3 py-1 rounded-lg bg-pink-100 text-pink-400 text-sm">Sebelumnya</span>
                        @else
                        <a href="{{ $posts->previousPageUrl() }}" class="px-3 py-1 rounded-lg bg-pink-50 text-pink-600 hover:bg-pink-100 text-sm transition-colors">Sebelumnya</a>
                        @endif
                        
                        @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="px-3 py-1 rounded-lg bg-pink-50 text-pink-600 hover:bg-pink-100 text-sm transition-colors">Selanjutnya</a>
                        @else
                        <span class="px-3 py-1 rounded-lg bg-pink-100 text-pink-400 text-sm">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Info Box -->
        <div class="mt-6 p-4 bg-gradient-to-r from-pink-50 to-pink-100 border border-pink-200 rounded-xl">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-pink-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <p class="text-sm text-pink-800 mb-2">
                        <strong>Panduan Validasi:</strong> Tinjau konten post sebelum menyetujui atau menolaknya. 
                        Pastikan konten sesuai dengan pedoman komunitas dan bebas dari konten yang tidak pantas.
                    </p>
                    <ul class="text-sm text-pink-700 space-y-1">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span><strong>Setujui</strong> untuk mempublikasikan post ke semua pengguna</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-red-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                            <span><strong>Tolak</strong> jika konten melanggar aturan atau tidak sesuai</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-8">
            <a href="{{ route('super.dashboard')  }}" class="inline-flex items-center text-pink-600 hover:text-pink-700 font-medium">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
    
    <script>
        // Add search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[type="text"]');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        if (row.cells.length < 6) return; // Skip empty row
                        
                        const title = row.querySelector('td:nth-child(2) .text-pink-900').textContent.toLowerCase();
                        const content = row.querySelector('td:nth-child(3) .text-pink-800').textContent.toLowerCase();
                        const author = row.querySelector('td:nth-child(4) .text-pink-900').textContent.toLowerCase();
                        
                        if (title.includes(searchTerm) || content.includes(searchTerm) || author.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
            
            // Filter functionality
            const filterLinks = document.querySelectorAll('a[href*="status="]');
            filterLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Add loading indicator
                    this.innerHTML = '<span class="animate-spin mr-1">⟳</span> Memuat...';
                });
            });
        });
        
        // Confirm reject action
        function confirmReject(postId) {
            return confirm('Apakah Anda yakin ingin menolak post ini?');
        }
    </script>
    
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</x-layouts.app>