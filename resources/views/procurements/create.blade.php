<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Paket Pengadaan Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('procurements.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Judul Paket Pengadaan</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded mt-1" required>
                    </div>
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Deskripsi & Spesifikasi Teknis</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded mt-1" required></textarea>
                    </div>
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Pagu Anggaran (Rp)</label>
                        <input type="number" name="budget" class="w-full border-gray-300 rounded mt-1" required>
                    </div>
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Batas Akhir Penawaran</label>
                        <input type="date" name="deadline" class="w-full border-gray-300 rounded mt-1" required>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('procurements.index') }}" class="px-4 py-2 bg-gray-300 rounded text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>