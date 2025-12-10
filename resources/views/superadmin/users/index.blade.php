<x-layouts.app :title="__('Manajemen User')">
    <div class="min-h-screen p-4 md:p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-800 mb-2">
                        Manajemen User
                    </h1>
                    <p class="text-pink-600">
                        Kelola semua pengguna dan peran mereka di sistem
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
            
            <!-- Stats Summary -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">Total Users</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $users->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">Super Admin</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $users->where('role', 'super admin')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">Admin</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $users->where('role', 'admin')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-pink-500 font-medium">User</p>
                    <p class="text-2xl font-bold text-pink-800">{{ $users->where('role', 'user')->count() }}</p>
                </div>
            </div>
        </div>
        
        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-gradient-to-r from-pink-100 to-pink-200 border-l-4 border-pink-500 rounded-r-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-pink-600 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-pink-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
        @endif
        
        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-pink-100 flex justify-between items-center">
                <h2 class="text-xl font-bold text-pink-800">Daftar Pengguna</h2>
                <div class="flex items-center space-x-2">
                    <div class="relative">
                        <input type="text" placeholder="Cari user..." class="pl-10 pr-4 py-2 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent">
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
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Role</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-pink-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-pink-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-pink-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-pink-900">#{{ $user->id }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-r from-pink-200 to-pink-300 flex items-center justify-center text-pink-700 font-bold">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-pink-900">{{ $user->name }}</div>
                                        <div class="text-sm text-pink-500">Terdaftar: {{ $user->created_at->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-pink-900">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $user->role == 'super admin' ? 'bg-pink-100 text-pink-800' : '' }}
                                    {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $user->role == 'user' ? 'bg-blue-100 text-blue-800' : '' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-2">
                                    <form action="{{ route('super.users.updateRole', $user->id) }}" method="POST" class="flex items-center space-x-2">
                                        @csrf
                                        <div class="relative">
                                            <select name="role" class="appearance-none bg-white border border-pink-200 rounded-lg py-2 pl-3 pr-8 text-sm text-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent">
                                                <option value="super admin" {{ $user->role == 'super admin' ? 'selected' : '' }}>Super Admin</option>
                                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                            </select>
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-pink-500">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-pink-500 to-pink-600 text-white text-sm font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200">
                                            Update
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('super.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-50 to-red-100 border border-red-200 text-red-600 text-sm font-medium rounded-lg hover:from-red-100 hover:to-red-200 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-200 transition-all duration-200 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            Hapus User
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination (if needed) -->
            @if($users->hasPages())
            <div class="px-6 py-4 border-t border-pink-100">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-pink-500">
                        Menampilkan <span class="font-medium">{{ $users->firstItem() }}</span> sampai <span class="font-medium">{{ $users->lastItem() }}</span> dari <span class="font-medium">{{ $users->total() }}</span> hasil
                    </div>
                    <div class="flex space-x-2">
                        @if($users->onFirstPage())
                        <span class="px-3 py-1 rounded-lg bg-pink-100 text-pink-400 text-sm">Sebelumnya</span>
                        @else
                        <a href="{{ $users->previousPageUrl() }}" class="px-3 py-1 rounded-lg bg-pink-50 text-pink-600 hover:bg-pink-100 text-sm transition-colors">Sebelumnya</a>
                        @endif
                        
                        @if($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="px-3 py-1 rounded-lg bg-pink-50 text-pink-600 hover:bg-pink-100 text-sm transition-colors">Selanjutnya</a>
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
                    <p class="text-sm text-pink-800">
                        <strong>Catatan:</strong> Perubahan role akan mempengaruhi akses pengguna ke sistem. 
                        Hapus user hanya jika benar-benar diperlukan karena aksi ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-8">
            <a href="{{ route('super.dashboard') }}" class="inline-flex items-center text-pink-600 hover:text-pink-700 font-medium">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
    
    <!-- Confirmation Modal Script -->
    <script>
        function confirmDelete(userId, userName) {
            if (confirm(`Apakah Anda yakin ingin menghapus user "${userName}"? Aksi ini tidak dapat dibatalkan.`)) {
                document.getElementById(`delete-form-${userId}`).submit();
            }
        }
        
        // Add search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[type="text"]');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const name = row.querySelector('td:nth-child(2) .text-pink-900').textContent.toLowerCase();
                        const email = row.querySelector('td:nth-child(3) .text-pink-900').textContent.toLowerCase();
                        
                        if (name.includes(searchTerm) || email.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
</x-layouts.app>