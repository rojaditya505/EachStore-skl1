@extends('dashboard-layouts.layout')

@section('content')

<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Edit Product</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">Nama Produk</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ $product->name }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >
            </div>

            <!-- Description -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea 
                    name="description"
                    rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >{{ $product->description }}</textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 font-medium">Harga</label>
                <input 
                    type="number" 
                    name="price" 
                    value="{{ $product->price }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >
            </div>

            <!-- Kategori -->
            <div>
                <label class="block mb-1 font-medium">Kategori</label>
                <select 
                    name="category_id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >
                    @foreach ($category as $cat)
                        <option 
                            value="{{ $cat->id }}" 
                            {{ $product->category_id == $cat->id ? 'selected' : '' }}
                        >
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Button -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                    Cancel
                </a>

                <button 
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    Update Product
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
