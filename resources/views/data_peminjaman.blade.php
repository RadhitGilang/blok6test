<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Data Peminjaman
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6">

                    <table class="w-full border-collapse">

                        <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            <th class="p-3 text-white">ID</th>
                            <th class="p-3 text-white">Pengguna</th>
                            <th class="p-3 text-white">Peralatan</th>
                            <th class="p-3 text-white">Tanggal Pinjam</th>
                            <th class="p-3 text-white">Tanggal Kembali</th>
                            <th class="p-3 text-white">Kondisi</th>
                            <th class="p-3 text-white">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($peminjamans as $peminjaman)

                    <tr class="border-b">

                        <td class="p-3 text-white">
                            {{ $peminjaman->id }}
                        </td>

                        <td class="p-3 text-white">
                            {{ $peminjaman->pengguna->nama ?? '-' }}
                        </td>

                        <td class="p-3 text-white">
                            {{ $peminjaman->peralatan->nama_peralatan ?? '-' }}
                        </td>

                        <td class="p-3 text-white">
                            {{ $peminjaman->tanggal_pinjam }}
                        </td>

                        <td class="p-3 text-white">
                            {{ $peminjaman->tanggal_kembali }}
                        </td>

                        <td class="p-3 text-white">
                            {{ $peminjaman->peralatan->kondisi ?? '-' }}
                        </td>

                        <td class="p-3 text-center">

                            <a href="{{ route('peminjaman.edit', $peminjaman->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}"
                                method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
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
    </div>
</x-app-layout>