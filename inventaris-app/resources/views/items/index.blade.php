<x-app-layout>
    <x-slot name="header">
        <div class="flex item-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Inventaris Barang
            </h2>
            @role('admin')
                <a href="{{ route('items.create') }}"
                   class="px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                    + Tambah Barang
                </a>
                @endrole
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
            <div class="p-4 bg-emerald-100 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('success') }}
X        </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-700">
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Stok</th>
                                <th class="px-4 py-3">Kondisi</th>
                                @role('admin')
                                <th class="px-4 py-3 text-right">Aksi</th>
                                @endrole
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($items as $item)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $item->code }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->name }}</td>
                                <td class="px-4 py-3">{{ $item->category->name }}</td>
                                <td class="px-4 py-3">{{ $item->stock }}</td>
                                <td class="px-4 py-3 capitalize">{{ str_replace('_',' ', $item->condition) }}</td>
                                @role('admin')
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('items.edit', $item->id) }}"
                                       class="text-indigo-600 hover:underline font-medium">Edit</a>
                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:underline font-medium">Hapus</button>
                                    </form>
                                </td>
                                @endrole
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data barang.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>