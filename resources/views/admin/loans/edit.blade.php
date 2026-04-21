@extends('layouts.admin')

@section('title', 'Edit Peminjaman')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Peminjaman #{{ $loan->id }}</h2>
        
        <div class="bg-white shadow-md sm:rounded-lg p-6">
            <form method="POST" action="{{ route('admin.loans.update', $loan) }}">
                @csrf
                @method('PUT')

                <!-- Pilih Siswa -->
                <div class="mb-5">
                    <label for="user_id" class="block mb-2 text-sm font-medium text-gray-900">Siswa</label>
                    <select id="user_id" name="user_id" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('user_id') border-red-500 @enderror" 
                            required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $loan->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pilih Proyektor -->
                <div class="mb-5">
                    <label for="projector_id" class="block mb-2 text-sm font-medium text-gray-900">Proyektor</label>
                    <select id="projector_id" name="projector_id" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('projector_id') border-red-500 @enderror" 
                            required>
                        <option value="">-- Pilih Proyektor --</option>
                        @foreach($projectors as $projector)
                            <option value="{{ $projector->id }}" {{ old('projector_id', $loan->projector_id) == $projector->id ? 'selected' : '' }}>
                                {{ $projector->name }} ({{ $projector->type }}) - Tersedia: {{ $projector->available_quantity }}
                            </option>
                        @endforeach
                    </select>
                    @error('projector_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Pinjam -->
                <div class="mb-5">
                    <label for="quantity" class="block mb-2 text-sm font-medium text-gray-900">Jumlah Pinjam</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $loan->quantity) }}" min="1"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('quantity') border-red-500 @enderror" 
                           required />
                    @error('quantity')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Pinjam -->
                <div class="mb-5">
                    <label for="loan_date" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Pinjam</label>
                    <input type="date" id="loan_date" name="loan_date" value="{{ old('loan_date', $loan->loan_date->format('Y-m-d')) }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('loan_date') border-red-500 @enderror" 
                           required />
                    @error('loan_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Kembali (Rencana) -->
                <div class="mb-5">
                    <label for="return_date" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Kembali (Rencana)</label>
                    <input type="date" id="return_date" name="return_date" value="{{ old('return_date', $loan->return_date->format('Y-m-d')) }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('return_date') border-red-500 @enderror" 
                           required />
                    @error('return_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Catatan -->
                <div class="mb-5">
                    <label for="notes" class="block mb-2 text-sm font-medium text-gray-900">Catatan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="3" 
                              class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $loan->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.loans.index') }}" 
                       class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                        Batal
                    </a>
                    <button type="submit" 
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none">
                        Perbarui Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection