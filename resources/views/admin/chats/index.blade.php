@extends('layouts.admin')

@section('title', 'Log Chat AI')
@section('page-title', 'Log Sesi Chat AI')

@section('content')
<div class="space-y-4">
    <p class="text-sm text-gray-500">Total: {{ $sessions->total() }} sesi percakapan</p>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium">Sesi</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden md:table-cell">Session Key</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium hidden lg:table-cell">Pesan</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden lg:table-cell">Dibuat</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($sessions as $session)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800 line-clamp-1">{{ $session->title ?? 'Tanpa Judul' }}</p>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <code class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-600">{{ Str::limit($session->session_key, 20) }}</code>
                    </td>
                    <td class="px-4 py-3 text-center hidden lg:table-cell">
                        <span class="bg-primary bg-opacity-10 text-primary text-xs font-medium px-2 py-1 rounded-full">
                            {{ $session->messages_count }} pesan
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs">
                        {{ $session->created_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.chats.show', $session) }}" class="text-primary hover:bg-green-50 p-1.5 rounded-lg transition" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.chats.destroy', $session) }}" onsubmit="return confirm('Hapus sesi chat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-gray-400">
                        <i class="fas fa-comments text-4xl mb-3"></i>
                        <p>Belum ada sesi chat</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $sessions->links() }}</div>
</div>
@endsection
