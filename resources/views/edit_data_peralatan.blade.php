<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Peralatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="{{ route('peralatan.update', $peralatan->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block mb-2 font-medium">
                                Nama Peralatan
                            </label>

                            <input
                                type="text"
                                name="nama_peralatan"
                                value="{{ $peralatan->nama_peralatan }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-medium">
                                Kategori
                            </label>

                            <input
                                type="text"
                                name="kategori"
                                value="{{ $peralatan->kategori }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-medium">
                                Jumlah Stok
                            </label>

                            <input
                                type="number"
                                name="jumlah_stok"
                                value="{{ $peralatan->jumlah_stok }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <div class="mb-6">
                            <label class="block mb-2 font-medium">
                                Kondisi
                            </label>

                            <select
                                name="kondisi"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                                <option value="Baik"
                                    {{ $peralatan->kondisi == 'Baik' ? 'selected' : '' }}>
                                    Baik
                                </option>

                                <option value="Rusak"
                                    {{ $peralatan->kondisi == 'Rusak' ? 'selected' : '' }}>
                                    Rusak
                                </option>

                            </select>
                        </div>

                        <div class="flex gap-3">

                            <button
                                type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">

                                Update

                            </button>

                            <a href="{{ route('peralatan.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">

                                Kembali

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>