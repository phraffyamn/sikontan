@extends('layouts.app')

@section('title', 'Chat Konsultan - SiKontan')

@push('styles')
<style>
    .chat-bubble-user { background: #f3f4f6; color: #1f2937; border-radius: 18px 18px 18px 4px; }
    .chat-bubble-consultant { background: #2F6B3F; color: white; border-radius: 18px 18px 4px 18px; }
</style>
@endpush

@section('content')
<div class="bg-cream min-h-screen py-6 px-4" x-data="konsultanChat()" x-init="init()">
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('konsultan.dashboard') }}" class="text-gray-400 hover:text-gray-600 text-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
            </a>
        </div>

        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-800">{{ $session->topic }}</h2>
                <p class="text-gray-500 text-sm">{{ $session->user->name }} • {{ $session->package?->name }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-right">
                    <div class="text-2xl font-mono font-bold" :class="remainingSeconds < 120 ? 'text-red-600' : 'text-primary'" x-text="formatTime(remainingSeconds)">--:--</div>
                    <p class="text-gray-400 text-xs">sisa waktu</p>
                </div>
                <form method="POST" action="{{ route('konsultan.session.end', $session) }}"
                      onsubmit="return confirm('Akhiri sesi ini?')">
                    @csrf
                    <button type="submit" class="text-red-500 border border-red-300 px-3 py-2 rounded-xl text-sm hover:bg-red-50 transition">
                        <i class="fas fa-stop-circle mr-1"></i> Akhiri
                    </button>
                </form>
            </div>
        </div>

        <!-- Chat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col" style="height: 65vh;">
            <div id="chat-messages" class="flex-1 overflow-y-auto p-5 space-y-4">
                <template x-for="msg in messages" :key="msg.id">
                    <div :class="msg.sender_type === 'consultant' ? 'flex justify-end' : 'flex justify-start'">
                        <div :class="msg.sender_type === 'consultant' ? 'chat-bubble-consultant' : 'chat-bubble-user'"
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

            <div class="border-t border-gray-100 p-4">
                <div x-show="sessionStatus === 'active'" class="flex items-end space-x-3">
                    <textarea x-model="newMessage" @keydown.enter.prevent="sendMessage()"
                              placeholder="Ketik balasan... (Enter untuk kirim)"
                              class="flex-1 px-4 py-3 border border-gray-200 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                              rows="2"></textarea>
                    <button @click="sendMessage()" :disabled="!newMessage.trim() || sending"
                            class="bg-primary text-white px-5 py-3 rounded-xl hover:bg-primary-light transition disabled:opacity-50">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                <div x-show="sessionStatus === 'completed'" class="text-center text-gray-400 py-2 text-sm">
                    Sesi telah berakhir
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function konsultanChat() {
    return {
        messages: @json($messages),
        newMessage: '',
        sending: false,
        sessionStatus: '{{ $session->status }}',
        remainingSeconds: {{ $session->remaining_seconds }},
        lastId: {{ $messages->last()?->id ?? 0 }},
        timer: null,

        init() {
            this.scrollToBottom();
            this.startTimer();
            setInterval(() => this.pollMessages(), 3000);
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const el = document.getElementById('chat-messages');
                if (el) el.scrollTop = el.scrollHeight;
            });
        },

        startTimer() {
            this.timer = setInterval(() => {
                if (this.remainingSeconds > 0) this.remainingSeconds--;
                else { clearInterval(this.timer); this.sessionStatus = 'completed'; }
            }, 1000);
        },

        formatTime(s) {
            return Math.floor(s/60).toString().padStart(2,'0') + ':' + (s%60).toString().padStart(2,'0');
        },

        formatDate(d) {
            return new Date(d).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

        async pollMessages() {
            try {
                const res = await fetch(`{{ route('konsultan.session.messages', $session) }}?after=${this.lastId}`);
                const data = await res.json();
                if (data.messages.length > 0) {
                    this.messages.push(...data.messages);
                    this.lastId = data.messages[data.messages.length - 1].id;
                    this.scrollToBottom();
                }
                if (data.status !== this.sessionStatus) {
                    this.sessionStatus = data.status;
                }
            } catch (e) {}
        },

        async sendMessage() {
            if (!this.newMessage.trim() || this.sending) return;
            this.sending = true;
            const msg = this.newMessage;
            this.newMessage = '';
            try {
                const res = await fetch('{{ route('konsultan.session.send', $session) }}', {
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
