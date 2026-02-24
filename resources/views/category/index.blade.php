@extends('dashboard-layouts.layout')

@section('content')

<div class="max-w-5xl mx-auto p-6">
    
    <h1 class="text-3xl font-bold mb-6">Daftar Kategori</h1>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-700 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Tambah -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <form action="{{route('category.store')}}" method="POST" class="flex gap-4 items-end">
            @csrf
            <div class="flex flex-col w-full">
                <label for="name" class="mb-1 font-medium">Nama Kategori</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    required
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>
            <button 
                type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition"
            >
                Tambah
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Kategori</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $item->name }}</td>
                    <td class="p-3 space-y-2">

                        <!-- Update -->
                        <form action="{{ route('category.update', $item->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            @method('PUT')
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ $item->name }}" 
                                required
                                class="border border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-yellow-400"
                            >
                            <button 
                                type="submit"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded transition"
                            >
                                Update
                            </button>
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('category.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit"
                                onclick="return confirm('Yakin mau hapus?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition"
                            >
                                Hapus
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
