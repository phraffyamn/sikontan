@extends('layouts.admin')

@section('title', 'Detail Chat')
@section('page-title', 'Detail Percakapan Chat')

@section('content')
<div class="max-w-3xl space-y-4">
    <a href="{{ route('admin.chats.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>

    <div class="bg-white rounded-2xl shadow-sm p-5">
        <div class="flex justify-between items-start mb-4 pb-4 border-b">
            <div>
                <h2 class="font-bold text-gray-800">{{ $chatSession->title ?? 'Tanpa Judul' }}</h2>
                <p class="text-sm text-gray-400">Session: <code class="bg-gray-100 px-1 rounded text-xs">{{ $chatSession->session_key }}</code></p>
                <p class="text-sm text-gray-400 mt-1">Dibuat: {{ $chatSession->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="bg-primary bg-opacity-10 text-primary text-sm font-medium px-3 py-1 rounded-full">{{ $messages->count() }} pesan</span>
        </div>

        <div class="space-y-4 max-h-screen overflow-y-auto">
            @foreach($messages as $msg)
            <div class="{{ $msg->role == 'user' ? 'flex justify-end' : 'flex' }}">
                @if($msg->role == 'assistant')
                <div class="w-8 h-8 bg-secondary rounded-full flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                    <i class="fas fa-robot text-white text-xs"></i>
                </div>
                @endif
                <div class="max-w-md">
                    <div class="{{ $msg->role == 'user' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700' }} rounded-2xl {{ $msg->role == 'user' ? 'rounded-tr-none' : 'rounded-tl-none' }} p-4 text-sm">
                        {!! nl2br(e($msg->content)) !!}
                    </div>
                    <p class="text-xs text-gray-400 mt-1 {{ $msg->role == 'user' ? 'text-right' : '' }}">
                        {{ ucfirst($msg->role) }} • {{ $msg->created_at->format('H:i') }}
                    </p>
                </div>
                @if($msg->role == 'user')
                <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0 ml-3 mt-1">
                    <i class="fas fa-user text-primary text-xs"></i>
                </div>
                @endif
            </div>
            @endforeach

            @if($messages->count() == 0)
            <div class="text-center py-10 text-gray-400">
                <i class="fas fa-comment-slash text-4xl mb-3"></i>
                <p>Tidak ada pesan dalam sesi ini</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
