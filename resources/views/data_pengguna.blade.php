<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Data Pengguna Lab
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6">

                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-900 dark:bg-gray-700/50 border-b dark:border-gray-700">
                                <th class="p-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">ID</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Lengkap</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Kontak</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Peran (Role)</th>
                                
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-900">
                            @foreach($penggunas as $pengguna)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                
                                <td class="p-4 font-mono text-sm text-gray-900 dark:text-gray-100">
                                    {{ $pengguna->id }}
                                </td>

                                <td class="p-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $pengguna->name ?? $pengguna->nama }}
                                </td>

                                <td class="p-4 text-sm text-gray-900 dark:text-gray-300">
                                    {{ $pengguna->no_hp ?? '-' }}
                                </td>

                                <td class="p-4 text-sm text-gray-900 dark:text-gray-300">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300">
                                        {{ $pengguna->role ?? 'Siswa/User' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>