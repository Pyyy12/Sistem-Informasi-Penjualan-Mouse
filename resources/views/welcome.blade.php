<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toko Mouse Murah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto">
        <header class="flex justify-between items-center bg-white p-4 shadow rounded-lg mb-6">
            <h1 class="text-2xl font-bold text-blue-600">MouseZone 🖱️</h1>
            <nav class="flex items-center gap-4">
                @auth
                    <span class="text-gray-700">Hi, <b>{{ Auth::user()->name }}</b> ({{ ucfirst(Auth::user()->role) }})</span>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="bg-purple-600 text-white px-3 py-1.5 rounded text-sm font-semibold">Dashboard Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-500 hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow text-sm">Register</a>
                @endauth
            </nav>
        </header>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <h2 class="text-xl font-bold mb-4 text-gray-800">Daftar Mouse Dijual</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($products as $product)
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4">{{ $product->description }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xl font-black text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">Stok: {{ $product->stock }}</span>
                    </div>

                    @auth
                        <form action="{{ route('products.buy', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2 rounded text-white font-bold {{ $product->stock > 0 ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-400 cursor-not-allowed' }}" {{ $product->stock > 0 ? '' : 'disabled' }}>
                                {{ $product->stock > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded font-bold text-sm">
                            Login Untuk Membeli
                        </a>
                    @endauth
                </div>
            @empty
                <div class="col-span-3 text-center py-10 text-gray-500">Belum ada barang penjualan dari admin.</div>
            @endforelse
        </div>
    </div>
</body>
</html>