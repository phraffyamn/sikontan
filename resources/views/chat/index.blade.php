@extends('layouts.app')

@section('title', 'AI Chatbot Pertanahan')

@section('content')
<div class="bg-cream min-h-screen py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-primary mb-2"><i class="fas fa-robot mr-2 text-secondary"></i>AI Chatbot Pertanahan</h1>
            <p class="text-gray-600">Konsultasi masalah pertanahan 24/7 dengan AI yang terlatih khusus hukum agraria Indonesia</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chat Area -->
            <div class="lg:col-span-2" x-data="chatApp()" x-init="init()">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col" style="height: 600px;">
                    <!-- Chat Header -->
                    <div class="bg-primary px-5 py-4 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                                <i class="fas fa-robot text-primary text-lg"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold">Asisten Pertanahan AI</p>
                                <div class="flex items-center space-x-1">
                                    <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                    <span class="text-green-200 text-xs">Online</span>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('chat.new-session') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-green-200 hover:text-white text-sm flex items-center space-x-1 transition">
                                <i class="fas fa-plus-circle"></i><span>Chat Baru</span>
                            </button>
                        </form>
                    </div>

                    <!-- Messages -->
                    <div class="flex-1 overflow-y-auto p-5 space-y-4" id="chat-messages" x-ref="chatContainer">
                        <!-- Welcome Message -->
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-robot text-white text-sm"></i>
                            </div>
                            <div class="max-w-xs lg:max-w-md">
                                <div class="bg-gray-100 rounded-2xl rounded-tl-none p-4 text-sm text-gray-700">
                                    <p class="font-medium text-primary mb-1">Halo! Saya Asisten Pertanahan AI 👋</p>
                                    <p>Saya siap membantu Anda dengan pertanyaan seputar:</p>
                                    <ul class="mt-2 space-y-1 text-xs text-gray-600">
                                        <li>• Sertifikat tanah (HM, HGB, HGU)</li>
                                        <li>• Proses BPN dan PPAT</li>
                                        <li>• Biaya balik nama dan AJB</li>
                                        <li>• Sengketa tanah</li>
                                        <li>• Hukum agraria Indonesia</li>
                                    </ul>
                                    <p class="mt-2">Silakan ketik pertanyaan Anda!</p>
                                </div>
                                <p class="text-xs text-gray-400 mt-1 ml-2">{{ now()->format('H:i') }}</p>
                            </div>
                        </div>

                        <!-- Existing Messages -->
                        @foreach($messages as $msg)
                        @if($msg->role === 'user')
                        <div class="flex items-start justify-end space-x-3">
                            <div class="max-w-xs lg:max-w-md">
                                <div class="bg-primary text-white rounded-2xl rounded-tr-none p-4 text-sm">
                                    {!! nl2br(e($msg->content)) !!}
                                </div>
                                <p class="text-xs text-gray-400 mt-1 text-right mr-2">{{ $msg->created_at->format('H:i') }}</p>
                            </div>
                            <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-primary text-sm"></i>
                            </div>
                        </div>
                        @else
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-robot text-white text-sm"></i>
                            </div>
                            <div class="max-w-xs lg:max-w-md">
                                <div class="bg-gray-100 rounded-2xl rounded-tl-none p-4 text-sm text-gray-700">
                                    {!! nl2br(e($msg->content)) !!}
                                </div>
                                <p class="text-xs text-gray-400 mt-1 ml-2">{{ $msg->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        @endforeach

                        <!-- Dynamic Messages (Alpine) -->
                        <template x-for="msg in dynamicMessages" :key="msg.id">
                            <div>
                                <div x-show="msg.role === 'user'" class="flex items-start justify-end space-x-3">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="bg-primary text-white rounded-2xl rounded-tr-none p-4 text-sm" x-text="msg.content"></div>
                                        <p class="text-xs text-gray-400 mt-1 text-right mr-2" x-text="msg.time"></p>
                                    </div>
                                    <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-user text-primary text-sm"></i>
                                    </div>
                                </div>
                                <div x-show="msg.role === 'assistant'" class="flex items-start space-x-3">
                                    <div class="w-8 h-8 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-robot text-white text-sm"></i>
                                    </div>
                                    <div class="max-w-xs lg:max-w-md">
                                        <div :class="msg.isNoCredit ? 'bg-amber-50 border border-amber-200 text-amber-800' : (msg.isError ? 'bg-red-50 border border-red-100 text-red-700' : 'bg-gray-100 text-gray-700')"
                                             class="rounded-2xl rounded-tl-none p-4 text-sm" x-html="msg.html || msg.content"></div>
                                        <div class="flex items-center gap-2 mt-1 ml-2">
                                            <p class="text-xs text-gray-400" x-text="msg.time"></p>
                                            <template x-if="msg.isNoCredit">
                                                <a href="{{ route('home') }}#konsultasi" class="text-xs text-amber-600 underline font-medium">→ Chat Langsung</a>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Typing Indicator -->
                        <div x-show="isTyping" x-cloak class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-robot text-white text-sm"></i>
                            </div>
                            <div class="bg-gray-100 rounded-2xl rounded-tl-none p-4">
                                <div class="flex space-x-1">
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="border-t border-gray-100 p-4">
                        <form @submit.prevent="sendMessage()" class="flex space-x-3">
                            <input x-model="userMessage" type="text"
                                   class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                                   placeholder="Ketik pertanyaan Anda tentang pertanahan..."
                                   :disabled="isLoading">
                            <button type="submit" :disabled="isLoading || !userMessage.trim()"
                                    class="bg-primary text-white px-5 py-3 rounded-xl hover:bg-primary-light transition disabled:opacity-50 disabled:cursor-not-allowed">
                                <i x-show="!isLoading" class="fas fa-paper-plane"></i>
                                <i x-show="isLoading" x-cloak class="fas fa-spinner fa-spin"></i>
                            </button>
                        </form>
                        <p class="text-xs text-gray-400 mt-2 text-center">Dibatasi 10 pesan per menit • AI dapat membuat kesalahan, selalu verifikasi informasi penting</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-4">
                <!-- Quick Questions -->
                <div class="bg-white rounded-2xl shadow-md p-5">
                    <h3 class="font-semibold text-primary mb-3"><i class="fas fa-lightbulb mr-2 text-accent"></i>Pertanyaan Populer</h3>
                    <div class="space-y-2" x-data>
                        @foreach([
                            'Bagaimana cara mengurus sertifikat tanah di BPN?',
                            'Apa perbedaan HM, HGB, dan HGU?',
                            'Berapa biaya balik nama sertifikat?',
                            'Apa saja syarat membuat AJB?',
                            'Bagaimana cara cek keaslian sertifikat?',
                            'Apa itu BPHTB dan cara menghitungnya?',
                        ] as $question)
                        <button onclick="document.querySelector('[x-ref=chatContainer]').__x.$data.quickAsk('{{ $question }}')"
                                class="w-full text-left text-sm text-gray-600 hover:text-primary hover:bg-cream p-2 rounded-lg transition border border-transparent hover:border-green-200">
                            <i class="fas fa-chevron-right text-xs text-secondary mr-1"></i>{{ $question }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Chat Langsung Card -->
                <div class="bg-primary text-white rounded-2xl p-5">
                    <h3 class="font-semibold mb-2"><i class="fas fa-headset mr-2 text-accent"></i>Konsultasi Manusia</h3>
                    <p class="text-green-200 text-sm mb-4">Butuh konsultasi lebih mendalam? Kirim pesan ke tim konsultan kami.</p>
                    <a href="{{ route('home') }}#konsultasi" class="bg-accent text-primary px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition block text-center">
                        Chat Langsung
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function chatApp() {
    return {
        userMessage: '',
        isLoading: false,
        isTyping: false,
        dynamicMessages: [],
        msgCounter: 0,

        init() {
            this.$nextTick(() => this.scrollToBottom());
        },

        scrollToBottom() {
            const container = document.getElementById('chat-messages');
            if (container) container.scrollTop = container.scrollHeight;
        },

        getCurrentTime() {
            return new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

        formatMessage(text) {
            // Convert **bold** to <strong>, newlines to <br>, and make URLs clickable
            return text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/\n/g, '<br>');
        },

        async sendMessage() {
            if (!this.userMessage.trim() || this.isLoading) return;

            const msg = this.userMessage.trim();
            this.userMessage = '';
            this.isLoading = true;

            this.dynamicMessages.push({
                id: ++this.msgCounter,
                role: 'user',
                content: msg,
                time: this.getCurrentTime()
            });

            this.$nextTick(() => this.scrollToBottom());
            this.isTyping = true;

            try {
                const response = await fetch('{{ route('chat.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message: msg })
                });

                const data = await response.json();
                this.isTyping = false;

                // Determine styling based on error type
                const isError = data.error_type !== null && data.error_type !== undefined;
                const isNoCredit = data.error_type === 'no_credit';

                this.dynamicMessages.push({
                    id: ++this.msgCounter,
                    role: 'assistant',
                    content: data.message,
                    html: this.formatMessage(data.message),
                    time: data.timestamp || this.getCurrentTime(),
                    isError: isError,
                    isNoCredit: isNoCredit,
                });

            } catch (e) {
                this.isTyping = false;
                this.dynamicMessages.push({
                    id: ++this.msgCounter,
                    role: 'assistant',
                    content: 'Terjadi kesalahan jaringan. Periksa koneksi dan coba lagi.',
                    html: 'Terjadi kesalahan jaringan. Periksa koneksi dan coba lagi.',
                    time: this.getCurrentTime(),
                    isError: true,
                });
            } finally {
                this.isLoading = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        quickAsk(question) {
            this.userMessage = question;
            this.sendMessage();
        }
    };
}
</script>
@endpush
@endsection
