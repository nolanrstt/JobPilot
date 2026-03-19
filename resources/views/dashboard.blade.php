<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Liste des utilisateurs
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-600 text-white rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <table class="min-w-full text-left text-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Nom</th>
                            <th class="px-4 py-2">Email</th>
                            <th class="px-4 py-2">Rôle</th>
                            <th class="px-4 py-2">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-b border-gray-700">
                                <td class="px-4 py-2">{{ $user->id }}</td>
                                <td class="px-4 py-2">{{ $user->name }}</td>
                                <td class="px-4 py-2">{{ $user->email }}</td>
                                <td class="px-4 py-2">{{ $user->role }}</td>

                                <td class="px-4 py-2">
                                    <form action="{{ route('users.updateRole', $user) }}" method="POST" class="flex items-center gap-2">
                                        @csrf

                                        <select name="role" class="text-black rounded">
                                            <option value="Candidat" {{ $user->role === 'Candidat' ? 'selected' : '' }}>Candidat</option>
                                            <option value="Entreprise" {{ $user->role === 'Entreprise' ? 'selected' : '' }}>Entreprise</option>
                                            <option value="Admin" {{ $user->role === 'Admin' ? 'selected' : '' }}>Admin</option>
                                        </select>

                                        <button type="submit" class="bg-blue-600 px-3 py-1 rounded text-white hover:bg-blue-700">
                                            Modifier
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</x-app-layout>
