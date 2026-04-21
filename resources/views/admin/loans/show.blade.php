@extends('layouts.admin')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Detail Peminjaman #{{ $loan->id }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.loans.index') }}" 
                   class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                    Kembali
                </a>
            </div>
        </div>

        <!-- Detail Peminjaman -->
        <div class="bg-white shadow-md sm:rounded-lg p-6 mb-8">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Siswa</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $loan->user->name }}</dd>
                    <dd class="text-sm text-gray-500">{{ $loan->user->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Proyektor</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $loan->projector->name }} ({{ $loan->projector->type }})</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Jumlah Pinjam</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $loan->quantity }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 font-semibold text-xs rounded-full
                            {{ $loan->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                            {{ ucfirst($loan->status) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Pinjam</dt>
                    <dd class="mt-1 text-gray-900">{{ $loan->loan_date->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Kembali (Rencana)</dt>
                    <dd class="mt-1 text-gray-900">{{ $loan->return_date->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Kembali (Aktual)</dt>
                    <dd class="mt-1 text-gray-900">{{ $loan->actual_return_date ? $loan->actual_return_date->format('d M Y') : '-' }}</dd>
                </div>
                @if($loan->fine)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Denda</dt>
                        <dd class="mt-1 text-gray-900">
                            Rp {{ number_format($loan->fine->amount, 0, ',', '.') }} 
                            <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                {{ $loan->fine->status === 'lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $loan->fine->status)) }}
                            </span>
                        </dd>
                    </div>
                @endif
                @if($loan->notes)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Catatan</dt>
                        <dd class="mt-1 text-gray-900">{{ $loan->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        @if($loan->status === 'dipinjam')
            <div class="flex justify-end">
                <button type="button"
                        data-modal-target="return-modal"
                        data-modal-toggle="return-modal"
                        class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none">
                    Proses Pengembalian
                </button>
            </div>

            <!-- Modal Pengembalian -->
            <div id="return-modal" tabindex="-1" aria-hidden="true"
                 class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow">
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Form Pengembalian
                            </h3>
                            <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                                    data-modal-toggle="return-modal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <form class="p-4 md:p-5" action="{{ route('admin.loans.return', $loan) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="actual_return_date" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Kembali Aktual</label>
                                <input type="date" name="actual_return_date" id="actual_return_date"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                       required>
                            </div>
                            <button type="submit"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                Proses Pengembalian
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection