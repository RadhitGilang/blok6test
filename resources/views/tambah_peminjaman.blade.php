<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Data Peminjaman
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block mb-2 text-white">Nama Pengguna</label>
                            <select name="pengguna_id" class="w-full border rounded p-2 bg-gray-700" required>
                                <option value="">-- Pilih Pengguna --</option>
                                @foreach($penggunas as $pengguna)
                                    <option value="{{ $pengguna->id }}">{{ $pengguna->name ?? $pengguna->nama }} (ID: {{ $pengguna->id }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-white">Nama Peralatan</label>
                            <select name="peralatan_id" class="w-full border rounded p-2 bg-gray-700" required>
                                <option value="">-- Pilih Peralatan --</option>
                                @foreach($peralatans as $peralatan)
                                    <option value="{{ $peralatan->id }}">{{ $peralatan->nama_peralatan ?? $peralatan->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-white">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="w-full border rounded p-2 bg-gray-700" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-white">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="w-full border rounded p-2 bg-gray-700" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-white">Jumlah Pinjam</label>
                            <input type="number" name="jumlah_pinjam" class="w-full border rounded p-2 bg-gray-700" required min="1">
                        </div>

                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                            Simpan
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>