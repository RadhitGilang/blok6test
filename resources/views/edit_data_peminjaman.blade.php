<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Data Peminjaman
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ route('peminjaman.update', $peminjamans->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block mb-2">ID Pengguna</label>
                            <input type="number"
                                name="pengguna_id"
                                value="{{ $peminjamans->pengguna_id }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">ID Peralatan</label>
                            <input type="number"
                                name="peralatan_id"
                                value="{{ $peminjamans->peralatan_id }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Tanggal Pinjam</label>
                            <input type="date"
                                name="tanggal_pinjam"
                                value="{{ $peminjamans->tanggal_pinjam }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Tanggal Kembali</label>
                            <input type="date"
                                name="tanggal_kembali"
                                value="{{ $peminjamans->tanggal_kembali }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Jumlah Pinjam</label>
                            <input type="number"
                                name="jumlah_pinjam"
                                value="{{ $peminjamans->jumlah_pinjam }}"
                                class="w-full border rounded p-2">
                        </div>

                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                            Update
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>