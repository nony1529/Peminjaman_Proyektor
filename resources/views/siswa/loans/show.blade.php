@extends('layouts.siswa')

@section('title', 'Detail Peminjaman')

@section('header-title', 'Detail Peminjaman #' . $loan->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Proyektor</dt>
                <dd class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ $loan->projector->name }} ({{ $loan->projector->type }})
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Jumlah</dt>
                <dd class="text-lg font-semibold text-gray-900 dark:text-white">{{ $loan->quantity }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal & Jam Pinjam</dt>
                <dd class="text-gray-900 dark:text-white">{{ $loan->loan_date->format('d M Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal & Jam Kembali (Rencana)</dt>
                <dd class="text-gray-900 dark:text-white">{{ $loan->return_date->format('d M Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                <dd>
                    <span class="px-2 py-1 font-semibold text-xs rounded-full
                        {{ $loan->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' }}">
                        {{ ucfirst($loan->status) }}
                    </span>
                </dd>
            </div>
            @if($loan->actual_return_date)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal & Jam Kembali Aktual</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $loan->actual_return_date->format('d M Y H:i') }}</dd>
                </div>
            @endif
            @if($loan->fine)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Denda</dt>
                    <dd class="text-red-600 dark:text-red-400 font-bold text-lg">
                        Rp {{ number_format($loan->fine->amount, 0, ',', '.') }}
                    </dd>
                    <dd class="text-sm text-gray-500 dark:text-gray-400">
                        Status: {{ ucfirst($loan->fine->status) }}
                    </dd>
                </div>
            @endif
        </dl>

        @if($loan->status === 'dipinjam')
            <div class="mt-6 flex justify-end">
                <button type="button"
                        data-modal-target="return-modal"
                        data-modal-toggle="return-modal"
                        class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-green-600 dark:hover:bg-green-700 focus:outline-none dark:focus:ring-green-800">
                    Kembalikan Proyektor
                </button>
            </div>

            <!-- Modal Pengembalian -->
            <div id="return-modal" tabindex="-1" aria-hidden="true"
                 class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Konfirmasi Pengembalian
                            </h3>
                            <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-toggle="return-modal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close</span>
                            </button>
                        </div>
                        <form action="{{ route('siswa.loans.return', $loan) }}" method="POST" class="p-4 md:p-5">
                            @csrf
                            <div class="mb-4">
                                <label for="actual_return_datetime" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Tanggal & Jam Kembali Aktual
                                </label>
                                <input type="datetime-local" 
                                       name="actual_return_datetime" 
                                       id="actual_return_datetime"
                                       value="{{ now()->format('Y-m-d\TH:i') }}"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                       required>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Isi dengan waktu saat Anda benar-benar mengembalikan proyektor.
                                </p>
                            </div>
                            <button type="submit"
                                    class="w-full text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                                Konfirmasi Pengembalian
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-4">
        <a href="{{ route('siswa.loans.index') }}" 
           class="inline-flex items-center text-blue-600 dark:text-blue-500 hover:underline">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke daftar peminjaman
        </a>
    </div>
</div>
@endsection