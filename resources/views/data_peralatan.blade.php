<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Data Peralatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class=" mb-4">
                <a href="{{ route('peralatan.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                    Tambah Peralatan
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6">

                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <th class="p-3 text-white text-left">ID</th>
                                <th class="p-3 text-white text-left">Nama Peralatan</th>
                                <th class="p-3 text-white text-left">Kategori</th>
                                <th class="p-3 text-white text-left">stok</th>
                                <th class="p-3 text-white text-left">Kondisi</th>
                                <th class="p-3 text-white text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($peralatans as $peralatan)

                            <tr class="border-b dark:border-gray-700 justify-content-center items-center">

                                <td class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    {{ $peralatan->id }}
                                </td  class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                                <td class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    {{ $peralatan->nama_peralatan }}
                                </td  class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                                <td class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    {{ $peralatan->kategori }}
                                </td>

                                <td class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    {{ $peralatan->jumlah_stok }}
                                </td>

                                <td class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    {{ $peralatan->kondisi }}
                                </td>

                                <td class="p-3 text-center">

                                    <a href="{{ route('peminjaman.create', $peralatan->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                                        Minjam

                                    </a>
                                    <br>
                                    <a href="{{ route('peralatan.edit', $peralatan->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                                        Edit

                                    </a>
                                    <br>
                                    <form action="{{ route('peralatan.destroy', $peralatan->id) }}"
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