<x-layouts.app :title="__('Buat Post Baru')">
    <div class=" p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800">
                        Buat Post Baru
                    </h1>
                    <p class="text-pink-600 mt-2">
                        Bagikan pemikiran dan pengalaman Anda dengan dunia
                    </p>
                    <div class="flex items-center mt-2">
                        <span class="px-3 py-1 bg-pink-100 text-pink-700 text-sm font-medium rounded-full">
                            Penulis: {{ auth()->user()->name }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-pink-500">Editor Post</p>
                        <p class="text-sm font-medium text-pink-700">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Progress Steps -->
            <div class="mt-8">
                <div class="flex items-center justify-center">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-pink-500 text-white flex items-center justify-center">
                            1
                        </div>
                        <div class="ml-2 text-sm font-medium text-pink-700">Tulis Konten</div>
                    </div>
                    
                    <div class="h-1 w-16 md:w-24 bg-pink-200 mx-4"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-pink-200 text-pink-400 flex items-center justify-center">
                            2
                        </div>
                        <div class="ml-2 text-sm text-pink-500">Preview</div>
                    </div>
                    
                    <div class="h-1 w-16 md:w-24 bg-pink-200 mx-4"></div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-pink-200 text-pink-400 flex items-center justify-center">
                            3
                        </div>
                        <div class="ml-2 text-sm text-pink-500">Kirim</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="max-w-4xl mx-auto">
            <!-- Error Messages -->
            @if($errors->any())
            <div class="mb-6 p-4 bg-gradient-to-r from-red-100 to-red-50 border-l-4 border-red-500 rounded-r-lg">
                <div class="flex items-center mb-3">
                    <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <h3 class="text-lg font-bold text-red-800">Perlu Perbaikan</h3>
                </div>
                <ul class="text-red-700 space-y-1 pl-8">
                    @foreach($errors->all() as $err)
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>{{ $err }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <!-- Form Container -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <!-- Form Header -->
                <div class="px-6 py-4 border-b border-pink-100 bg-pink-50">
                    <h2 class="text-xl font-bold text-pink-800">Formulir Post Baru</h2>
                    <p class="text-sm text-pink-600 mt-1">
                        Post Anda akan melalui proses validasi oleh admin sebelum dipublikasikan
                    </p>
                </div>
                
                <!-- Form Content -->
                <form action="{{ route('user.posts.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <!-- Title Section -->
                    <div class="mb-8">
                        <label for="title" class="block text-sm font-medium text-pink-700 mb-2">
                            Judul Post <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                value="{{ old('title') }}"
                                class="w-full px-4 py-3 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent transition-all duration-200"
                                placeholder="Masukkan judul yang menarik perhatian..."
                                oninput="updateCharCount('title', 'title-count', 100)"
                            >
                            <div class="absolute right-3 top-3">
                                <span id="title-count" class="text-xs text-pink-400">0/100</span>
                            </div>
                        </div>
                        <p class="text-xs text-pink-500 mt-2">
                            Buat judul yang menarik dan deskriptif. Maksimal 100 karakter.
                        </p>
                    </div>
                    
                    <!-- Content Section -->
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-2">
                            <label for="content" class="block text-sm font-medium text-pink-700">
                                Konten Post <span class="text-red-500">*</span>
                            </label>
                            <div class="flex space-x-2">
                                <button type="button" onclick="formatText('bold')" class="p-1 text-pink-600 hover:text-pink-800 hover:bg-pink-100 rounded" title="Bold">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4 4a1 1 0 011-1h4a1 1 0 010 2v11a1 1 0 01-2 0v-5H5a1 1 0 010-2h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button type="button" onclick="formatText('italic')" class="p-1 text-pink-600 hover:text-pink-800 hover:bg-pink-100 rounded" title="Italic">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M8 4a1 1 0 00-1 1v11a1 1 0 102 0V5a1 1 0 00-1-1zm6 0a1 1 0 00-1 1v11a1 1 0 102 0V5a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button type="button" onclick="insertLink()" class="p-1 text-pink-600 hover:text-pink-800 hover:bg-pink-100 rounded" title="Insert Link">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <textarea 
                            id="content" 
                            name="content" 
                            rows="12"
                            class="w-full px-4 py-3 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent transition-all duration-200 font-mono"
                            placeholder="Mulailah menulis konten Anda di sini..."
                            oninput="updateCharCount('content', 'content-count', 5000)"
                        >{{ old('content') }}</textarea>
                        
                        <div class="flex justify-between items-center mt-2">
                            <p class="text-xs text-pink-500">
                                Gunakan format sederhana. Post akan melalui validasi sebelum dipublikasikan.
                            </p>
                            <span id="content-count" class="text-xs text-pink-400">0/5000</span>
                        </div>
                    </div>
                    
                    <!-- Additional Options -->
                    <div class="mb-8 p-4 bg-pink-50 rounded-lg">
                        <h3 class="text-sm font-medium text-pink-700 mb-3">Opsi Tambahan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="allow_comments" class="rounded border-pink-300 text-pink-600 focus:ring-pink-200" checked>
                                    <span class="ml-2 text-sm text-pink-700">Izinkan komentar</span>
                                </label>
                                <p class="text-xs text-pink-500 ml-6 mt-1">Pengguna dapat memberikan komentar pada post Anda</p>
                            </div>
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="featured" class="rounded border-pink-300 text-pink-600 focus:ring-pink-200">
                                    <span class="ml-2 text-sm text-pink-700">Tandai sebagai featured</span>
                                </label>
                                <p class="text-xs text-pink-500 ml-6 mt-1">Post akan ditampilkan lebih menonjol</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preview Section -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-pink-800">Preview</h3>
                            <button type="button" onclick="togglePreview()" class="text-sm text-pink-600 hover:text-pink-800 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span id="preview-toggle-text">Tampilkan Preview</span>
                            </button>
                        </div>
                        
                        <div id="preview-container" class="hidden border border-pink-200 rounded-lg p-6 bg-white">
                            <h2 id="preview-title" class="text-2xl font-bold text-pink-800 mb-4">Judul Post</h2>
                            <div id="preview-content" class="prose prose-pink max-w-none">
                                <p class="text-pink-600">Konten post akan muncul di sini...</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-pink-100">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-200 to-pink-300 flex items-center justify-center text-pink-700 font-bold text-xs">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-pink-900">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-pink-500">Penulis</p>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="px-2 py-1 text-xs bg-amber-100 text-amber-800 rounded-full">Menunggu Validasi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-6 border-t border-pink-100">
                        <div class="text-sm text-pink-600">
                            <p>Pastikan konten Anda sudah sesuai sebelum mengirim.</p>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('user.posts') }}" class="px-6 py-3 bg-white border border-pink-200 text-pink-700 font-medium rounded-lg hover:bg-pink-50 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                </svg>
                                Kembali
                            </a>
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Kirim untuk Validasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Tips Panel -->
            <div class="mt-8 bg-gradient-to-r from-pink-50 to-pink-100 border border-pink-200 rounded-xl p-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-pink-200 flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-pink-800 mb-3">Tips Menulis Post yang Baik</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white p-4 rounded-lg">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-bold text-pink-700">Judul Menarik</h4>
                                </div>
                                <p class="text-sm text-pink-700">Buat judul yang jelas dan menarik perhatian pembaca.</p>
                            </div>
                            
                            <div class="bg-white p-4 rounded-lg">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-bold text-pink-700">Konten Berkualitas</h4>
                                </div>
                                <p class="text-sm text-pink-700">Sajikan informasi yang akurat dan bermanfaat bagi pembaca.</p>
                            </div>
                            
                            <div class="bg-white p-4 rounded-lg">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-bold text-pink-700">Struktur Jelas</h4>
                                </div>
                                <p class="text-sm text-pink-700">Gunakan paragraf dan struktur yang mudah dibaca.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize character counters
            updateCharCount('title', 'title-count', 100);
            updateCharCount('content', 'content-count', 5000);
            
            // Update preview when typing
            const titleInput = document.getElementById('title');
            const contentInput = document.getElementById('content');
            
            if (titleInput) {
                titleInput.addEventListener('input', function() {
                    updatePreview();
                });
            }
            
            if (contentInput) {
                contentInput.addEventListener('input', function() {
                    updatePreview();
                });
            }
            
            // Initialize preview
            updatePreview();
        });
        
        function updateCharCount(inputId, counterId, maxLength) {
            const input = document.getElementById(inputId);
            const counter = document.getElementById(counterId);
            
            if (input && counter) {
                const length = input.value.length;
                counter.textContent = `${length}/${maxLength}`;
                
                if (length > maxLength * 0.9) {
                    counter.classList.remove('text-pink-400');
                    counter.classList.add('text-red-500');
                } else {
                    counter.classList.remove('text-red-500');
                    counter.classList.add('text-pink-400');
                }
            }
        }
        
        function formatText(format) {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            let formattedText = '';
            let newCursorPos = 0;
            
            switch(format) {
                case 'bold':
                    formattedText = `**${selectedText}**`;
                    newCursorPos = start + 2 + selectedText.length;
                    break;
                case 'italic':
                    formattedText = `*${selectedText}*`;
                    newCursorPos = start + 1 + selectedText.length;
                    break;
            }
            
            // Replace selected text with formatted text
            textarea.value = textarea.value.substring(0, start) + 
                           formattedText + 
                           textarea.value.substring(end);
            
            // Update preview
            updatePreview();
            
            // Restore cursor position
            textarea.focus();
            textarea.setSelectionRange(newCursorPos, newCursorPos);
        }
        
        function insertLink() {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            const url = prompt('Masukkan URL:', 'https://');
            if (url) {
                const linkText = selectedText || 'teks link';
                const formattedLink = `[${linkText}](${url})`;
                const newCursorPos = start + formattedLink.length;
                
                textarea.value = textarea.value.substring(0, start) + 
                               formattedLink + 
                               textarea.value.substring(end);
                
                updatePreview();
                
                textarea.focus();
                textarea.setSelectionRange(newCursorPos, newCursorPos);
            }
        }
        
        function togglePreview() {
            const previewContainer = document.getElementById('preview-container');
            const toggleText = document.getElementById('preview-toggle-text');
            
            if (previewContainer.classList.contains('hidden')) {
                previewContainer.classList.remove('hidden');
                toggleText.textContent = 'Sembunyikan Preview';
            } else {
                previewContainer.classList.add('hidden');
                toggleText.textContent = 'Tampilkan Preview';
            }
            
            // Update preview content
            updatePreview();
        }
        
        function updatePreview() {
            const titleInput = document.getElementById('title');
            const contentInput = document.getElementById('content');
            const previewTitle = document.getElementById('preview-title');
            const previewContent = document.getElementById('preview-content');
            
            if (titleInput && previewTitle) {
                const title = titleInput.value || 'Judul Post';
                previewTitle.textContent = title;
            }
            
            if (contentInput && previewContent) {
                const content = contentInput.value || 'Konten post akan muncul di sini...';
                // Simple markdown parsing for preview
                let formattedContent = content
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*(.*?)\*/g, '<em>$1</em>')
                    .replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" class="text-pink-600 hover:text-pink-800 underline">$1</a>')
                    .replace(/\n/g, '<br>');
                
                previewContent.innerHTML = formattedContent;
            }
        }
        
        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const title = document.getElementById('title').value.trim();
                const content = document.getElementById('content').value.trim();
                
                if (!title) {
                    e.preventDefault();
                    alert('Judul post tidak boleh kosong.');
                    document.getElementById('title').focus();
                    return false;
                }
                
                if (!content) {
                    e.preventDefault();
                    alert('Konten post tidak boleh kosong.');
                    document.getElementById('content').focus();
                    return false;
                }
                
                if (title.length > 100) {
                    e.preventDefault();
                    alert('Judul terlalu panjang. Maksimal 100 karakter.');
                    document.getElementById('title').focus();
                    return false;
                }
                
                if (content.length > 5000) {
                    e.preventDefault();
                    alert('Konten terlalu panjang. Maksimal 5000 karakter.');
                    document.getElementById('content').focus();
                    return false;
                }
                
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<span class="animate-spin mr-2">⟳</span> Mengirim...';
                    submitBtn.disabled = true;
                }
            });
        }
    </script>
    
    <style>
        .prose {
            color: #374151;
        }
        
        .prose a {
            color: #db2777;
            text-decoration: underline;
        }
        
        .prose a:hover {
            color: #be185d;
        }
        
        .prose strong {
            font-weight: 600;
            color: #374151;
        }
        
        .prose em {
            font-style: italic;
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Custom scrollbar for textarea */
        textarea::-webkit-scrollbar {
            width: 8px;
        }
        
        textarea::-webkit-scrollbar-track {
            background: #fdf2f8;
            border-radius: 4px;
        }
        
        textarea::-webkit-scrollbar-thumb {
            background: #fbcfe8;
            border-radius: 4px;
        }
        
        textarea::-webkit-scrollbar-thumb:hover {
            background: #f9a8d4;
        }
    </style>
</x-layouts.app>