@extends('layouts.app')

@section('title', 'Direktori PPAT & Notaris')

@section('content')
<div class="bg-primary py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl font-bold text-white mb-2"><i class="fas fa-user-tie mr-2 text-accent"></i>Direktori PPAT & Notaris</h1>
        <p class="text-green-200">Temukan PPAT dan Notaris terpercaya di Bogor dan Depok</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    <!-- Filter Form -->
    <form method="GET" action="{{ route('ppat.index') }}" class="bg-white rounded-2xl shadow-md p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau alamat..."
                       class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <select name="kota" class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                <option value="">Semua Kota</option>
                <option value="Bogor" {{ request('kota') == 'Bogor' ? 'selected' : '' }}>Bogor</option>
                <option value="Depok" {{ request('kota') == 'Depok' ? 'selected' : '' }}>Depok</option>
            </select>
            <select name="jenis" class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                <option value="">Semua Jenis</option>
                <option value="PPAT" {{ request('jenis') == 'PPAT' ? 'selected' : '' }}>PPAT</option>
                <option value="Notaris" {{ request('jenis') == 'Notaris' ? 'selected' : '' }}>Notaris</option>
                <option value="Keduanya" {{ request('jenis') == 'Keduanya' ? 'selected' : '' }}>PPAT & Notaris</option>
            </select>
        </div>
        <div class="flex gap-3 mt-4">
            <button type="submit" class="bg-primary text-white px-6 py-3 rounded-xl font-medium hover:bg-primary-light transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            @if(request('search') || request('kota') || request('jenis'))
            <a href="{{ route('ppat.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition">
                Reset Filter
            </a>
            @endif
        </div>
    </form>

    <!-- Info Bar -->
    <div class="flex items-center justify-between mb-6">
        <p class="text-gray-600">Ditemukan <strong class="text-primary">{{ $ppatList->total() }}</strong> entri</p>
        <div class="flex gap-2">
            <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full"><i class="fas fa-map-marker-alt mr-1"></i>Bogor</span>
            <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full"><i class="fas fa-map-marker-alt mr-1"></i>Depok</span>
        </div>
    </div>

    @if($ppatList->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($ppatList as $ppat)
        <div class="card-hover bg-white rounded-2xl shadow-md border border-gray-100 p-5">
            <!-- Header -->
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-start space-x-3">
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-tie text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 leading-tight">{{ $ppat->nama }}</h3>
                        @if($ppat->gelar)
                        <p class="text-xs text-gray-500">{{ $ppat->gelar }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Badges -->
            <div class="flex flex-wrap gap-2 mb-4">
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    @if($ppat->jenis == 'PPAT') bg-green-100 text-green-700
                    @elseif($ppat->jenis == 'Notaris') bg-blue-100 text-blue-700
                    @else bg-purple-100 text-purple-700 @endif">
                    <i class="fas fa-certificate mr-1"></i>{{ $ppat->jenis }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    @if($ppat->kota == 'Bogor') bg-emerald-100 text-emerald-700
                    @else bg-sky-100 text-sky-700 @endif">
                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $ppat->kota }}
                </span>
            </div>

            <!-- Details -->
            <div class="space-y-2 text-sm text-gray-600">
                @if($ppat->no_sk)
                <div class="flex items-start space-x-2">
                    <i class="fas fa-id-card text-secondary mt-0.5 w-4"></i>
                    <span>SK: {{ $ppat->no_sk }}</span>
                </div>
                @endif
                @if($ppat->alamat)
                <div class="flex items-start space-x-2">
                    <i class="fas fa-map-marker-alt text-secondary mt-0.5 w-4"></i>
                    <span>{{ $ppat->alamat }}</span>
                </div>
                @endif
                @if($ppat->telp)
                <div class="flex items-center space-x-2">
                    <i class="fas fa-phone text-secondary w-4"></i>
                    <a href="tel:{{ $ppat->telp }}" class="text-primary hover:underline">{{ $ppat->telp }}</a>
                </div>
                @endif
                @if($ppat->email)
                <div class="flex items-center space-x-2">
                    <i class="fas fa-envelope text-secondary w-4"></i>
                    <a href="mailto:{{ $ppat->email }}" class="text-primary hover:underline truncate">{{ $ppat->email }}</a>
                </div>
                @endif
            </div>

            <!-- Status -->
            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                <span class="{{ $ppat->aktif ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }} text-xs px-3 py-1 rounded-full font-medium">
                    <i class="fas fa-{{ $ppat->aktif ? 'check-circle' : 'times-circle' }} mr-1"></i>
                    {{ $ppat->aktif ? 'Aktif' : 'Tidak Aktif' }}
                </span>
                @if($ppat->telp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', '62' . ltrim($ppat->telp, '0')) }}"
                   target="_blank" rel="noopener"
                   class="text-green-600 hover:text-green-700 text-sm font-medium">
                    <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $ppatList->links() }}
    </div>
    @else
    <div class="text-center py-20">
        <i class="fas fa-user-slash text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-500 mb-2">Data Tidak Ditemukan</h3>
        <p class="text-gray-400">Tidak ada PPAT/Notaris yang sesuai dengan filter pencarian.</p>
    </div>
    @endif
</div>
@endsection
