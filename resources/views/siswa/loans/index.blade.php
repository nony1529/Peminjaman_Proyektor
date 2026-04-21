@extends('layouts.siswa')

@section('title', 'Peminjaman Aktif')

@section('header-title', 'Peminjaman Aktif Saya')

@section('content')
<div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Proyektor</th>
                    <th scope="col" class="px-6 py-3">Jumlah</th>
                    <th scope="col" class="px-6 py-3">Tgl & Jam Pinjam</th>
                    <th scope="col" class="px-6 py-3">Tgl & Jam Kembali (Rencana)</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $loan->projector->name }} ({{ $loan->projector->type }})
                        </td>
                        <td class="px-6 py-4">{{ $loan->quantity }}</td>
                        <td class="px-6 py-4">{{ $loan->loan_date->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">{{ $loan->return_date->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 font-semibold text-xs rounded-full
                                {{ $loan->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' }}">
                                {{ ucfirst($loan->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('siswa.loans.show', $loan) }}" 
                                   class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Detail</a>
                                @if($loan->status === 'dipinjam')
                                    <button type="button"
                                            data-modal-target="return-modal-{{ $loan->id }}"
                                            data-modal-toggle="return-modal-{{ $loan->id }}"
                                            class="font-medium text-green-600 dark:text-green-500 hover:underline">
                                        Kembalikan
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Pengembalian -->
                    @if($loan->status === 'dipinjam')
                    <div id="return-modal-{{ $loan->id }}" tabindex="-1" aria-hidden="true"
                         class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative p-4 w-full max-w-md max-h-full">
                            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Konfirmasi Pengembalian
                                    </h3>
                                    <button type="button"
                                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                            data-modal-toggle="return-modal-{{ $loan->id }}">
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                        </svg>
                                        <span class="sr-only">Close</span>
                                    </button>
                                </div>
                                <form action="{{ route('siswa.loans.return', $loan) }}" method="POST" class="p-4 md:p-5">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="actual_return_datetime_{{ $loan->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Tanggal & Jam Kembali Aktual
                                        </label>
                                        <input type="datetime-local" 
                                               name="actual_return_datetime" 
                                               id="actual_return_datetime_{{ $loan->id }}"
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
                @empty
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada peminjaman aktif.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $loans->links() }}
    </div>
</div>
@endsection