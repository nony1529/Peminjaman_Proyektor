@extends('layouts.admin')

@section('title', 'Detail Proyektor')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Detail Proyektor: {{ $projector->name }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.projectors.edit', $projector) }}" 
                   class="text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    Edit
                </a>
                <a href="{{ route('admin.projectors.index') }}" 
                   class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                    Kembali
                </a>
            </div>
        </div>

        <!-- Detail Proyektor -->
        <div class="bg-white shadow-md sm:rounded-lg p-6 mb-8">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nama</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $projector->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tipe</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $projector->type }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Kuantitas</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $projector->total_quantity }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tersedia</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $projector->available_quantity }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                    <dd class="mt-1 text-gray-900">{{ $projector->description ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="bg-white shadow-md sm:rounded-lg overflow-hidden">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Riwayat Peminjaman</h3>
            </div>
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">Siswa</th>
                            <th scope="col" class="px-6 py-3">Jumlah</th>
                            <th scope="col" class="px-6 py-3">Tanggal Pinjam</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projector->loans as $loan)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $loan->user->name }}
                                </td>
                                <td class="px-6 py-4">{{ $loan->quantity }}</td>
                                <td class="px-6 py-4">{{ $loan->loan_date->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 font-semibold text-xs rounded-full
                                        {{ $loan->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.loans.show', $loan) }}" 
                                       class="font-medium text-blue-600 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white border-b">
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection