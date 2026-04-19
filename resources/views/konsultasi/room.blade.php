@extends('layouts.app')

@section('title', 'Ruang Konsultasi - SiKontan')

@push('styles')
<style>
    .chat-bubble-user { background: #2F6B3F; color: white; border-radius: 18px 18px 4px 18px; }
    .chat-bubble-consultant { background: white; color: #1f2937; border-radius: 18px 18px 18px 4px; border: 1px solid #e5e7eb; }
    #chat-messages { scroll-behavior: smooth; }
</style>
@endpush

@section('content')
<div class="bg-cream min-h-screen py-6 px-4" x-data="chatRoom()" x-init="init()">
    <div class="max-w-3xl mx-auto">

        <!-- Session Header -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-800">{{ $session->topic }}</h2>
                <p class="text-gray-500 text-sm">
                    {{ $session->package?->name }} •
                    @if($session->status === 'active')
                        <span class="text-green-600">Sesi Aktif</span>
                    @elseif($session->status === 'waiting')
                        <span class="text-yellow-600">Menunggu Konsultan...</span>
                    @else
                        <span class="text-gray-500">Sesi Selesai</span>
                    @endif
                </p>
            </div>
            <div class="text-right">
                @if($session->status === 'active')
                <div class="text-2xl font-mono font-bold" :class="remainingSeconds < 120 ? 'text-red-600' : 'text-primary'" x-text="formatTime(remainingSeconds)">
                    --:--
                </div>
                <p class="text-gray-400 text-xs">sisa waktu</p>
                @elseif($session->status === 'waiting')
                <div class="flex items-center text-yellow-600">
                    <i class="fas fa-spinner fa-spin mr-2"></i>
                    <span class="text-sm">Menunggu...</span>
                </div>
                @else
                <span class="text-gray-400 text-sm">Sesi Selesai</span>
                @endif
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-4">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
        @endif

        <!-- Chat Area -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col" style="height: 65vh;">
            <!-- Messages -->
            <div id="chat-messages" class="flex-1 overflow-y-auto p-5 space-y-4">
                @if($messages->isEmpty())
                <div class="text-center text-gray-400 py-8">
                    @if($session->status === 'waiting')
                    <i class="fas fa-clock text-3xl mb-3 text-yellow-400"></i>
                    <p class="font-medium">Menunggu konsultan bergabung...</p>
                    <p class="text-sm mt-1">Harap tunggu, konsultan akan segera bergabung.</p>
                    @else
                    <i class="fas fa-comments text-3xl mb-3"></i>
                    <p>Mulai percakapan...</p>
                    @endif
                </div>
                @endif

                <template x-for="msg in messages" :key="msg.id">
                    <div :class="msg.sender_type === 'user' ? 'flex justify-end' : 'flex justify-start'">
                        <div :class="msg.sender_type === 'user' ? 'chat-bubble-user' : 'chat-bubble-consultant'"
                             class="max-w-xs lg:max-w-md px-4 py-3 text-sm shadow-sm">
                            <p x-text="msg.message"></p>
                            <p class="text-xs mt-1 opacity-60" x-text="formatDate(msg.created_at)"></p>
                        </div>
                    </div>
                </template>

                <div x-show="sessionStatus === 'completed'" class="text-center py-4">
                    <span class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full text-sm">Sesi telah berakhir</span>
                </div>
            </div>

            <!-- Input Area -->
            <div class="border-t border-gray-100 p-4">
                <div x-show="sessionStatus === 'active'" class="flex items-end space-x-3">
                    <textarea x-model="newMessage" @keydown.enter.prevent="sendMessage()"
                              placeholder="Ketik pesan... (Enter untuk kirim)"
                              class="flex-1 px-4 py-3 border border-gray-200 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                              rows="2"></textarea>
                    <button @click="sendMessage()" :disabled="!newMessage.trim() || sending"
                            class="bg-primary text-white px-5 py-3 rounded-xl hover:bg-primary-light transition disabled:opacity-50">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                <div x-show="sessionStatus === 'waiting'" class="text-center text-gray-400 py-2 text-sm">
                    <i class="fas fa-lock mr-1"></i> Chat akan aktif setelah konsultan bergabung
                </div>
                <div x-show="sessionStatus === 'completed'" class="flex items-center justify-between">
                    <span class="text-gray-500 text-sm">Sesi telah berakhir</span>
                    <a href="{{ route('konsultasi.rate', $session) }}" class="bg-accent text-primary px-4 py-2 rounded-xl text-sm font-semibold hover:bg-yellow-400 transition">
                        <i class="fas fa-star mr-1"></i> Beri Ulasan
                    </a>
                </div>
            </div>
        </div>

        <!-- End Session Button -->
        <div x-show="sessionStatus === 'active'" class="mt-4 text-right">
            <form method="POST" action="{{ route('konsultasi.end', $session) }}"
                  onsubmit="return confirm('Akhiri sesi sekarang?')">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700 text-sm border border-red-300 px-4 py-2 rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-stop-circle mr-1"></i> Akhiri Sesi
                </button>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
function chatRoom() {
    return {
        messages: @json($messages),
        newMessage: '',
        sending: false,
        sessionStatus: '{{ $session->status }}',
        remainingSeconds: {{ $session->remaining_seconds }},
        lastId: {{ $messages->last()?->id ?? 0 }},
        timer: null,
        pollInterval: null,

        init() {
            this.scrollToBottom();
            if (this.sessionStatus === 'active') {
                this.startTimer();
            }
            this.pollInterval = setInterval(() => this.pollMessages(), 3000);
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const el = document.getElementById('chat-messages');
                if (el) el.scrollTop = el.scrollHeight;
            });
        },

        startTimer() {
            this.timer = setInterval(() => {
                if (this.remainingSeconds > 0) {
                    this.remainingSeconds--;
                } else {
                    clearInterval(this.timer);
                    this.sessionStatus = 'completed';
                }
            }, 1000);
        },

        formatTime(seconds) {
            const m = Math.floor(seconds / 60).toString().padStart(2, '0');
            const s = (seconds % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        },

        formatDate(dateStr) {
            const d = new Date(dateStr);
            return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

        async pollMessages() {
            try {
                const res = await fetch(`{{ route('konsultasi.messages', $session) }}?after=${this.lastId}`);
                const data = await res.json();

                if (data.messages.length > 0) {
                    this.messages.push(...data.messages);
                    this.lastId = data.messages[data.messages.length - 1].id;
                    this.scrollToBottom();
                }

                if (data.status !== this.sessionStatus) {
                    this.sessionStatus = data.status;
                    if (data.status === 'active' && !this.timer) {
                        this.remainingSeconds = data.remaining_seconds;
                        this.startTimer();
                    }
                    if (data.status === 'completed') {
                        clearInterval(this.timer);
                        clearInterval(this.pollInterval);
                    }
                }
            } catch (e) {}
        },

        async sendMessage() {
            if (!this.newMessage.trim() || this.sending) return;
            this.sending = true;
            const msg = this.newMessage;
            this.newMessage = '';

            try {
                const res = await fetch('{{ route('konsultasi.send', $session) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ message: msg }),
                });
                const data = await res.json();
                if (data.success) {
                    this.messages.push(data.message);
                    this.lastId = data.message.id;
                    this.scrollToBottom();
                }
            } catch (e) {}
            this.sending = false;
        },
    };
}
</script>
@endpush
@endsection
