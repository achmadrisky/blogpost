<h2 class="text-2xl font-bold mb-4">User Terbanned</h2>

<table class="min-w-full bg-white shadow rounded-lg">
    <thead>
        <tr class="bg-gray-100">
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Banned Sampai</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($bannedUsers as $user)
            <tr class="border-b">
                <td class="p-3">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3">{{ $user->banned_until }}</td>
                <td class="p-3 text-center">

                    <form action="{{ route('superadmin.users.unban', $user->id) }}" 
                          method="POST"
                          onsubmit="return confirm('Unban user ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            Unban
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>