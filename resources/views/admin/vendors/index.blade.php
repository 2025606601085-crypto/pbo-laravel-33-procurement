<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen & Verifikasi Vendor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Perusahaan</th>
                            <th class="p-3 border">PIC / Email</th>
                            <th class="p-3 border">NPWP</th>
                            <th class="p-3 border">Status</th>
                            <th class="p-3 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr>
                                <td class="p-3 border font-semibold">{{ $vendor->company_name }}</td>
                                <td class="p-3 border">{{ $vendor->user->name }} ({{ $vendor->user->email }})</td>
                                <td class="p-3 border">{{ $vendor->npwp ?? '-' }}</td>
                                <td class="p-3 border uppercase font-bold">{{ $vendor->status }}</td>
                                <td class="p-3 border space-x-2">
                                    @if($vendor->status !== 'verified')
                                        <form action="{{ route('admin.vendors.verify', $vendor) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" style="background-color: #16a34a; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" class="text-sm">
                                                Verifikasi
                                            </button>
                                        </form>
                                    @endif
                                    @if($vendor->status !== 'rejected')
                                        <form action="{{ route('admin.vendors.reject', $vendor) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" class="text-sm">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Belum ada vendor terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>