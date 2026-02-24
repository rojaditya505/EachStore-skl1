@extends('dashboard-layouts.layout')

@section('content')

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Product List</h1>
        <a href="{{ route('products.create') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
            + Create Product
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Deskripsi</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $item)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3 font-medium">{{ $item->name }}</td>
                    <td class="p-3 text-gray-600">{{ $item->description }}</td>
                    <td class="p-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="p-3">
                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-sm">
                            {{ $item->category->name }}
                        </span>
                    </td>
                    <td class="p-3 flex gap-2">

                        <a href="{{ route('products.edit', $item->id) }}"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded transition">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin mau hapus product ini?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
