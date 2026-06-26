<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kategori') }}: {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-2"><strong>Nama:</strong> {{ $category->name }}</p>
                    <p class="mb-2">
                        <strong>Dibuat:</strong>
                        {{ optional($category->created_at)->format('d M Y, H:i') ?? 'Belum tersedia' }}
                    </p>
                    <p class="mb-4">
                        <strong>Diperbarui:</strong>
                        {{ optional($category->updated_at)->format('d M Y, H:i') ?? 'Belum tersedia' }}
                    </p>

                    <h3 class="font-bold text-lg mb-4">
                        Daftar Produk ({{ $category->products->count() }})
                    </h3>

                    @if($category->products->isNotEmpty())
                        <table class="table-auto w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Nama Produk</th>
                                    <th class="border border-gray-300 px-4 py-2 text-right">Harga</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->products as $index => $product)
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $product->name }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:underline">Lihat</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500">Belum ada produk di kategori ini.</p>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('categories.edit', $category) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded mr-2">Edit</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                        <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>