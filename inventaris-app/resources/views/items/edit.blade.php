<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Barang</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('items.update', $item) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Barang</label>
                        <input type="text" name="code" value="{{ old('code', $item->code) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                        <input type="text" name="name" value="{{ old('name', $item->name) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $item->stock) }}" min="0" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                            <select name="condition" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                                <option value="baik" @selected(old('condition', $item->condition) === 'baik')>Baik</option>
                                <option value="rusak_ringan" @selected(old('condition', $item->condition) === 'rusak_ringan')>Rusak Ringan</option>
                                <option value="rusak_berat" @selected(old('condition', $item->condition) === 'rusak_berat')>Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('items.index') }}" class="px-4 py-2 text-sm text-gray-600 border rounded-lg">Batal</a>
                        <button type="submit" class="px-4 py-2 text-sm bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>