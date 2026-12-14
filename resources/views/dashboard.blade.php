<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard E-Procurement
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700">Selamat datang, <strong>{{ Auth::user()->name }}</strong> (Role: <span class="uppercase font-bold text-blue-600">{{ Auth::user()->role }}</span>)</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-600">
                    <div class="text-sm text-gray-500">Total Paket Pengadaan</div>
                    <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Procurement::count() }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-600">
                    <div class="text-sm text-gray-500">Tender Aktif (Open)</div>
                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\Procurement::where('status', 'open')->count() }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-600">
                    <div class="text-sm text-gray-500">Vendor Terverifikasi</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ \App\Models\Vendor::where('status', 'verified')->count() }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <div class="text-sm text-gray-500">Kontrak SPK Terbit</div>
                    <div class="text-2xl font-bold text-amber-600">{{ \App\Models\Contract::count() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>