<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">POV Admin - Manajemen Mouse</h1>
            <a href="{{ route('welcome') }}" class="text-blue-600 hover:underline">← Lihat Toko Utama</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-lg font-bold mb-4 text-gray-700">Tambah Mouse Baru</h2>
            <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="name" placeholder="Nama Mouse" class="p-2 border rounded" required>
                    <input type="number" name="price" placeholder="Harga Jual (Rp)" class="p-2 border rounded" required>
                    <input type="number" name="stock" placeholder="Stok Barang" class="p-2 border rounded" required>
                </div>
                <textarea name="description" placeholder="Deskripsi Singkat" class="w-full p-2 border rounded" rows="2"></textarea>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded font-bold hover:bg-green-700">Simpan Barang</button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <h2 class="text-lg font-bold p-4 text-gray-700 border-b">Ubah Stok & Barang</h2>
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600 text-sm">
                    <tr>
                        <th class="p-3">Nama Mouse</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Sisa Stok</th>
                        <th class="p-3 text-center">Atur Stok</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach($products as $product)
                        <tr class="border-b">
                            <td class="p-3 font-semibold">{{ $product->name }}</td>
                            <td class="p-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded font-bold text-xs {{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $product->stock }} Pcs
                                </span>
                            </td>
                            <td class="p-3">
                                <form action="{{ route('admin.products.updateStock', $product->id) }}" method="POST" class="flex justify-center items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="stock" value="{{ $product->stock }}" class="w-16 p-1 border rounded text-center">
                                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Ubah</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>