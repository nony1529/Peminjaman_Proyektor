@extends('layouts.siswa')

@section('title', 'Pinjam Proyektor')

@section('header-title', 'Form Peminjaman Proyektor')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form method="POST" action="{{ route('siswa.loans.store') }}" onsubmit="return validateSameDay()">
            @csrf

            <!-- Pilih Proyektor -->
            <div class="mb-4">
                <label for="projector_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih Proyektor</label>
                <select name="projector_id" id="projector_id" 
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('projector_id') border-red-500 @enderror" 
                        required>
                    <option value="">-- Pilih Proyektor --</option>
                    @foreach($projectors as $projector)
                        <option value="{{ $projector->id }}" {{ old('projector_id') == $projector->id ? 'selected' : '' }}>
                            {{ $projector->name }} ({{ $projector->type }}) - Tersedia: {{ $projector->available_quantity }}
                        </option>
                    @endforeach
                </select>
                @error('projector_id')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah -->
            <div class="mb-4">
                <label for="quantity" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah</label>
                <input type="number" name="quantity" id="quantity" min="1" value="{{ old('quantity', 1) }}" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('quantity') border-red-500 @enderror" 
                       required>
                @error('quantity')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal & Jam Pinjam -->
            <div class="mb-4">
                <label for="loan_datetime" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal & Jam Pinjam</label>
                <input type="datetime-local" name="loan_datetime" id="loan_datetime" 
                       value="{{ old('loan_datetime', now()->format('Y-m-d\TH:i')) }}"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('loan_datetime') border-red-500 @enderror" 
                       required>
                @error('loan_datetime')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal & Jam Kembali -->
            <div class="mb-4">
                <label for="return_datetime" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal & Jam Kembali (Rencana)</label>
                <input type="datetime-local" name="return_datetime" id="return_datetime" 
                       value="{{ old('return_datetime') }}"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('return_datetime') border-red-500 @enderror" 
                       required>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Harus di hari yang sama dengan tanggal pinjam.</p>
                @error('return_datetime')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('siswa.dashboard') }}" 
                   class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                    Batal
                </a>
                <button type="submit" 
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Pinjam Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Validasi sisi klien: pastikan tanggal pinjam dan kembali di hari yang sama
    function validateSameDay() {
        const loanInput = document.getElementById('loan_datetime');
        const returnInput = document.getElementById('return_datetime');
        
        if (!loanInput.value || !returnInput.value) {
            alert('Harap isi tanggal dan jam pinjam serta kembali.');
            return false;
        }
        
        const loanDate = loanInput.value.split('T')[0];
        const returnDate = returnInput.value.split('T')[0];
        
        if (loanDate !== returnDate) {
            alert('Peminjaman hanya bisa dilakukan dalam hari yang sama. Silakan sesuaikan tanggal kembali.');
            return false;
        }
        
        const loanDateTime = new Date(loanInput.value);
        const returnDateTime = new Date(returnInput.value);
        
        if (returnDateTime <= loanDateTime) {
            alert('Tanggal dan jam kembali harus setelah tanggal dan jam pinjam.');
            return false;
        }
        
        return true;
    }
    
    // Optional: ketika return_datetime berubah, cek langsung
    document.getElementById('return_datetime').addEventListener('change', function() {
        const loanInput = document.getElementById('loan_datetime');
        const returnInput = document.getElementById('return_datetime');
        if (loanInput.value && returnInput.value) {
            const loanDate = loanInput.value.split('T')[0];
            const returnDate = returnInput.value.split('T')[0];
            if (loanDate !== returnDate) {
                alert('Peringatan: Tanggal kembali harus sama dengan tanggal pinjam.');
            }
        }
    });
</script>
@endpush
@endsection