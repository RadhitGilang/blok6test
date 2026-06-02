<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Peralatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                <form action="{{ route('peralatan.store') }}" method="POST">

                    @csrf

                    <div class="mb-4 ">
                        <label class="block mb-2 text-white">Nama Peralatan</label>

                        <input type="text"
                               name="nama_peralatan"
                               class="w-full rounded border-gray-300">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 text-white">Kategori</label>

                        <input type="text"
                               name="kategori"
                               class="w-full rounded border-gray-300">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 text-white">Jumlah Stok</label>

                        <input type="number"
                               name="jumlah_stok"
                               class="w-full rounded border-gray-300">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 text-white">Kondisi</label>

                        <select name="kondisi"
                                class="w-full rounded border-gray-300">

                            <option value="Baik">Baik</option>
                            <option value="Rusak">Rusak</option>

                        </select>
                    </div>

                    <button
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">

                        Simpan

                    </button>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>