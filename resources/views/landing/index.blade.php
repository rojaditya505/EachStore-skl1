<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EachStore</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

  <!-- Navbar -->
  <nav class="bg-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-blue-600">EachStore</h1>
      <div class="space-x-6 hidden md:flex">
        <a href="#" class="text-gray-700 hover:text-blue-600">Home</a>
        <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-blue-600">Orders</a>
        <a href="#" class="text-gray-700 hover:text-blue-600">Category</a>
        <a href="#" class="text-gray-700 hover:text-blue-600">Login</a>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="bg-blue-600 text-white py-20">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-4xl font-bold mb-4">Temukan Elektronik Terbaik Disini</h2>
      <p class="mb-6">Laptop, Smartphone, Headset, dan banyak lagi dengan harga terbaik.</p>
      <a href="#" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200">
        Shop Now
      </a>
    </div>
  </section>

  <!-- Product -->
  <section class="container mx-auto px-6 pb-16 mt-12">
    <h3 class="text-2xl font-bold mb-6 text-center">Produk Terbaru</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      @foreach($products as $item)
      <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
        <img src="https://via.placeholder.com/400x250" class="rounded-t-xl" alt="product">
        <div class="p-6">
          <h4 class="font-semibold text-lg">{{ $item->name }}</h4>
          <p class="text-gray-600 text-sm mb-3">{{ $item->description }}</p>

          <div class="flex justify-between items-center">
            <span class="text-blue-600 font-bold">
              Rp {{ number_format($item->price, 0, ',', '.') }}
            </span>

            <button 
              onclick="openModal('{{ $item->id }}','{{ $item->name }}')" 
              class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
              Beli
            </button>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </section>

  <!-- Order Modal -->
  <div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white w-96 rounded-xl shadow-lg p-6 relative">

      <button onclick="closeModal()" 
        class="absolute top-2 right-3 text-gray-500 hover:text-red-500 text-xl">
        &times;
      </button>

      <h3 class="text-xl font-bold mb-4">Order Produk</h3>

      <form action="{{ route('order.make') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" id="product_id">

        <div class="mb-3">
          <label class="block text-sm font-semibold mb-1">Produk</label>
          <input type="text" id="product_name"
            class="w-full border rounded-lg px-3 py-2 bg-gray-100" readonly>
        </div>

        <div class="mb-3">
          <label class="block text-sm font-semibold mb-1">Jumlah</label>
          <input type="number" name="quantity" min="1" required
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
          <label class="block text-sm font-semibold mb-1">Metode Pembayaran</label>
          <select name="payment" required
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Metode --</option>
            <option value="Transfer">Transfer</option>
            <option value="QRIS">QRIS</option>
            <option value="COD">COD</option>
          </select>
        </div>

        <button type="submit"
          class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
          Konfirmasi Order
        </button>
      </form>

    </div>
  </div>

  <footer class="bg-gray-900 text-white py-6">
    <div class="container mx-auto text-center">
      <p>© 2026 EachSmake All rights reserved.</p>
    </div>
  </footer>

<script>
  function openModal(id, name) {
    document.getElementById('orderModal').classList.remove('hidden');
    document.getElementById('orderModal').classList.add('flex');
    document.getElementById('product_id').value = id;
    document.getElementById('product_name').value = name;
  }

  function closeModal() {
    document.getElementById('orderModal').classList.add('hidden');
    document.getElementById('orderModal').classList.remove('flex');
  }
</script>

</body>
</html>
