<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Produk') }}: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-2"><strong>Nama:</strong> {{ $product->name }}</p>
                    <p class="mb-2"><strong>Kategori:</strong> {{ $product->category->name ?? 'Tanpa Kategori' }}</p>
                    <p class="mb-2"><strong>Deskripsi:</strong> {{ $product->description ?? '-' }}</p>
                    <p class="mb-2"><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="mb-2"><strong>Dibuat:</strong> {{ $product->created_at->format('d M Y, H:i') }}</p>
                    <p class="mb-4"><strong>Diperbarui:</strong> {{ $product->updated_at->format('d M Y, H:i') }}</p>

                    <div>
                        <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded mr-2">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>