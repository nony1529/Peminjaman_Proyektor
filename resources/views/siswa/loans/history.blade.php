@extends('layouts.siswa')

@section('title', 'Riwayat Peminjaman')

@section('header-title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Proyektor</th>
                    <th scope="col" class="px-6 py-3">Jumlah</th>
                    <th scope="col" class="px-6 py-3">Tgl & Jam Pinjam</th>
                    <th scope="col" class="px-6 py-3">Tgl & Jam Kembali</th>
                    <th scope="col" class="px-6 py-3">Denda</th>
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
                        <td class="px-6 py-4">
                            {{ $loan->actual_return_date ? $loan->actual_return_date->format('d M Y H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($loan->fine)
                                <span class="font-medium {{ $loan->fine->status === 'lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    Rp {{ number_format($loan->fine->amount, 0, ',', '.') }}
                                </span>
                                <span class="text-xs block {{ $loan->fine->status === 'lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    ({{ ucfirst($loan->fine->status) }})
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('siswa.loans.show', $loan) }}" 
                               class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            Belum ada riwayat peminjaman.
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