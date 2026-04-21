@extends('layouts.admin')

@section('title', 'Riwayat Peminjaman')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Riwayat Peminjaman</h2>
        <p class="text-gray-500">Daftar semua peminjaman yang sudah selesai.</p>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">Siswa</th>
                    <th scope="col" class="px-6 py-3">Proyektor</th>
                    <th scope="col" class="px-6 py-3">Jumlah</th>
                    <th scope="col" class="px-6 py-3">Tgl Pinjam</th>
                    <th scope="col" class="px-6 py-3">Tgl Kembali</th>
                    <th scope="col" class="px-6 py-3">Denda</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $loan->user->name }}
                        </td>
                        <td class="px-6 py-4">{{ $loan->projector->name }} ({{ $loan->projector->type }})</td>
                        <td class="px-6 py-4">{{ $loan->quantity }}</td>
                        <td class="px-6 py-4">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td class="px-6 py-4">{{ $loan->actual_return_date ? $loan->actual_return_date->format('d M Y') : '-' }}</td>
                        <td class="px-6 py-4">
                            @if($loan->fine)
                                Rp {{ number_format($loan->fine->amount, 0, ',', '.') }}
                                <span class="ml-2 text-xs {{ $loan->fine->status === 'lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    ({{ $loan->fine->status }})
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 font-semibold text-xs rounded-full bg-green-100 text-green-800">
                                {{ ucfirst($loan->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.loans.show', $loan) }}" 
                               class="font-medium text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white border-b">
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $loans->links() }}
    </div>
@endsection