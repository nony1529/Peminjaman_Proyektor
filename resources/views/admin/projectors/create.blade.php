@extends('layouts.admin')

@section('title', 'Tambah Proyektor')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Proyektor Baru</h2>
        
        <div class="bg-white shadow-md sm:rounded-lg p-6">
            <form method="POST" action="{{ route('admin.projectors.store') }}">
                @csrf

                <!-- Nama -->
                <div class="mb-5">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Nama Proyektor</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('name') border-red-500 @enderror" 
                           required autofocus />
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipe -->
                <div class="mb-5">
                    <label for="type" class="block mb-2 text-sm font-medium text-gray-900">Tipe Proyektor</label>
                    <input type="text" id="type" name="type" value="{{ old('type') }}" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('type') border-red-500 @enderror" 
                           required />
                    @error('type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Total -->
                <div class="mb-5">
                    <label for="total_quantity" class="block mb-2 text-sm font-medium text-gray-900">Jumlah Total</label>
                    <input type="number" id="total_quantity" name="total_quantity" value="{{ old('total_quantity') }}" min="1"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('total_quantity') border-red-500 @enderror" 
                           required />
                    @error('total_quantity')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-900">Deskripsi (Opsional)</label>
                    <textarea id="description" name="description" rows="4" 
                              class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.projectors.index') }}" 
                       class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                        Batal
                    </a>
                    <button type="submit" 
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none">
                        Simpan Proyektor
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection