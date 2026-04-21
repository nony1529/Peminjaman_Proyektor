@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('header-title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <!-- Card Total Proyektor -->
        <a href="{{ route('admin.projectors.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 dark:bg-indigo-900">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h5 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalProjectors }}</h5>
                    <p class="text-gray-500 dark:text-gray-400">Total Proyektor</p>
                </div>
            </div>
        </a>

        <!-- Card Proyektor Tersedia -->
        <a href="{{ route('admin.projectors.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h5 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $availableProjectors }}</h5>
                    <p class="text-gray-500 dark:text-gray-400">Tersedia</p>
                </div>
            </div>
        </a>

        <!-- Card Peminjaman Aktif -->
        <a href="{{ route('admin.loans.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 dark:bg-yellow-900">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h5 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $activeLoans }}</h5>
                    <p class="text-gray-500 dark:text-gray-400">Dipinjam</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Tabel Peminjaman Terbaru -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <div class="p-4 bg-white dark:bg-gray-800 border-b dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Peminjaman Aktif Terbaru</h3>
        </div>
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Siswa</th>
                    <th class="px-6 py-3">Proyektor</th>
                    <th class="px-6 py-3">Tgl Pinjam</th>
                    <th class="px-6 py-3">Tgl Kembali</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLoans as $loan)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="px-6 py-4">{{ $loan->user->name }}</td>
                        <td class="px-6 py-4">{{ $loan->projector->name }} ({{ $loan->projector->type }})</td>
                        <td class="px-6 py-4">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td class="px-6 py-4">{{ $loan->return_date->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr class="bg-white dark:bg-gray-800">
                        <td colspan="4" class="px-6 py-4 text-center">Tidak ada peminjaman aktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection