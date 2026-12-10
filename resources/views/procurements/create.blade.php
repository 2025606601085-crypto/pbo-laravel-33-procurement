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
                    <div class="flex justify-end space-x-2 pt-2">
                        <a href="{{ route('procurements.index') }}" style="background-color: #d1d5db; color: #1f2937; padding: 8px 16px; border-radius: 6px; font-weight: 600; text-decoration: none;" class="text-sm">
                            Batal
                        </a>
                        <button type="submit" style="background-color: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" class="text-sm">
                            Simpan Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>