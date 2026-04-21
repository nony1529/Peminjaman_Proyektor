@php
    if (auth()->user()->role === 'admin') {
        header('Location: ' . route('admin.dashboard'));
        exit;
    }
@endphp