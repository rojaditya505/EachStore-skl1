<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Order Saya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-blue-600 shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <div class="text-white font-bold text-xl">
            Order Saya
        </div>

        <a href="{{ route('landing.index') }}"
           class="bg-white text-blue-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100 transition">
            Kembali
        </a>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 py-8">

    <!-- Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white border border-blue-100 p-6 rounded-xl shadow-sm">
            <p class="text-blue-500 text-sm font-medium">Total Order</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">
                {{ $orders->count() }}
            </p>
        </div>

        <div class="bg-white border border-blue-100 p-6 rounded-xl shadow-sm">
            <p class="text-blue-500 text-sm font-medium">Total Item Dibeli</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">
                {{ $orders->sum('qty') }}
            </p>
        </div>

        <div class="bg-white border border-blue-100 p-6 rounded-xl shadow-sm">
            <p class="text-blue-500 text-sm font-medium">Total Belanja</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">
                Rp {{ number_format($orders->sum(fn($o) => ($o->product->price ?? 0) * $o->qty), 0, ',', '.') }}
            </p>
        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">
            <thead class="bg-blue-50 text-blue-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="text-left px-6 py-4">Produk</th>
                    <th class="text-left px-6 py-4">Harga</th>
                    <th class="text-left px-6 py-4">Jumlah</th>
                    <th class="text-left px-6 py-4">Pembayaran</th>
                    <th class="text-left px-6 py-4">Total</th>
                    <th class="text-left px-6 py-4">Tanggal</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($orders as $order)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $order->product->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($order->product->price ?? 0, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $order->qty }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full 
                                @if($order->payment == 'COD')
                                    bg-blue-100 text-blue-600
                                @else
                                    bg-gray-100 text-gray-600
                                @endif">
                                {{ strtoupper($order->payment) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 font-bold text-blue-600">
                            Rp {{ number_format(($order->product->price ?? 0) * $order->qty, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @endforeach

                @if($orders->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center py-10 text-blue-500">
                            Belum ada order
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

    </div>

</main>

</body>
</html>
