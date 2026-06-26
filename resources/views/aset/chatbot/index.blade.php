@extends('layouts.app')

@section('title', 'Chatbot Pengadaan')

@section('content')
<div class="h-[calc(100vh-8rem)] min-h-[600px] flex flex-col bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden" 
     x-data="chatbot()" 
     x-init="initChat">
    
    <!-- Chat Header -->
    <div class="bg-[#faf5ff] dark:bg-gray-800/80 border-b border-[#e9d5ff] dark:border-gray-700 px-6 py-4 flex items-center justify-between shadow-sm z-10 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white dark:bg-gray-700 rounded-full flex items-center justify-center border border-[#e9d5ff] dark:border-gray-600 shadow-sm relative">
                <svg class="w-6 h-6 text-[#a855f7] dark:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white dark:border-gray-700 rounded-full"></div>
            </div>
            <div>
                <h3 class="text-base font-bold text-gray-800 dark:text-white leading-tight">Asisten AI</h3>
            </div>
        </div>
        <button @click="clearChat" class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-600 text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            Bersihkan Chat
        </button>
    </div>

    <!-- Chat Messages Area -->
    <div class="flex-1 overflow-y-auto p-4 md:p-6 space-y-6 bg-gray-50/50 dark:bg-gray-900/20" id="chat-container">
        
        <!-- Welcome Message Component -->
        <template x-if="messages.length === 0">
            <div class="h-full flex flex-col items-center justify-center text-center max-w-md mx-auto space-y-4 opacity-70">
                <div class="w-16 h-16 bg-[#faf5ff] dark:bg-primary/20 rounded-2xl flex items-center justify-center text-[#a855f7] dark:text-primary mb-2 transform rotate-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h4 class="text-lg font-bold text-gray-800 dark:text-gray-200">Halo! Saya Asisten AI</h4>
                <p class="text-sm text-gray-500 dark:text-gray-400">Anda bisa menanyakan berbagai hal seputar data manajemen aset.</p>
                <div class="flex flex-wrap justify-center gap-2 pt-2">
                    <button @click="inputMessage = 'Bantu saya hitung nilai vendor.'; sendMessage()" class="text-xs px-3 py-1.5 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 hover:border-[#a855f7] hover:text-[#a855f7] transition">✨ Hitung nilai vendor</button>
                    <button @click="inputMessage = 'Bagaimana syarat pemeliharaan rutin?'; sendMessage()" class="text-xs px-3 py-1.5 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 hover:border-[#a855f7] hover:text-[#a855f7] transition">✨ Syarat pemeliharaan</button>
                    <button @click="inputMessage = 'Nama kegiatan ameraf baru ini progressnya sudah sampai mana?'; sendMessage()" class="text-xs px-3 py-1.5 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 hover:border-[#a855f7] hover:text-[#a855f7] transition">✨ Progress kegiatan</button>
                </div>
            </div>
        </template>

        <!-- Message Loop -->
        <template x-for="(msg, index) in messages" :key="index">
            <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                <div :class="msg.role === 'user' ? 'bg-[#a855f7] text-white rounded-2xl rounded-tr-sm' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-200 rounded-2xl rounded-tl-sm shadow-sm'"
                     class="max-w-[85%] md:max-w-[75%] px-4 py-3 relative group">
                    <div class="text-[15px] leading-relaxed whitespace-pre-wrap break-words" x-html="formatMessage(msg.content)"></div>
                </div>
            </div>
        </template>

        <!-- Loading Bubble -->
        <div x-show="loading" class="flex justify-start">
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-200 rounded-2xl rounded-tl-sm shadow-sm px-4 py-3 flex items-center gap-1.5 w-16">
                <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
            </div>
        </div>
        
    </div>

    <!-- Chat Input Area -->
    <div class="bg-white dark:bg-gray-800 p-4 border-t border-gray-200 dark:border-gray-700 shrink-0">
        <div class="flex items-end gap-2">
            <div class="relative flex-1 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-600 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary transition-all">
                <textarea 
                    x-model="inputMessage" 
                    @keydown.enter.prevent="if(!$event.shiftKey) sendMessage()"
                    rows="1"
                    placeholder="Tulis pesan Anda ke AI..." 
                    class="w-full bg-transparent border-0 px-4 py-3 text-[15px] text-gray-800 dark:text-gray-200 placeholder-gray-400 focus:ring-0 resize-none max-h-32 m-0"
                    oninput="this.style.height = ''; this.style.height = Math.min(this.scrollHeight, 128) + 'px'"
                ></textarea>
            </div>
            <button 
                @click="sendMessage"
                :disabled="loading || inputMessage.trim() === ''"
                class="w-12 h-[48px] shrink-0 bg-[#a855f7] hover:bg-[#9333ea] text-white rounded-xl flex flex-col items-center justify-center transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-5 h-5 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V6m0 0l-8 8m8-8l8 8"></path></svg>
            </button>
        </div>
        <p class="text-[11px] text-center text-gray-400 mt-2">AI dapat membuat kesalahan. Harap periksa kembali informasi penting.</p>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('chatbot', () => ({
        messages: [],
        inputMessage: '',
        loading: false,

        initChat() {
            // Restore from localStorage if exists
            const saved = localStorage.getItem('chatHistory');
            if (saved) {
                this.messages = JSON.parse(saved);
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        async sendMessage() {
            if (this.inputMessage.trim() === '') return;

            // Add user message to UI
            const userText = this.inputMessage;
            this.inputMessage = '';
            
            // reset textarea height
            const textarea = this.$root.querySelector('textarea');
            if (textarea) textarea.style.height = '48px';

            this.messages.push({ role: 'user', content: userText });
            this.saveChat();
            this.$nextTick(() => this.scrollToBottom());

            // Prepare payload
            const apiMessages = this.messages.map(m => ({
                role: m.role,
                content: m.content
            }));

            this.loading = true;
            this.$nextTick(() => this.scrollToBottom());

            try {
                // Sent to local Laravel proxy
                const response = await fetch('/chatbot/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        messages: apiMessages
                    })
                });

                const data = await response.json();

                if (response.ok && data.choices && data.choices.length > 0) {
                    const aiResponse = data.choices[0].message.content;
                    
                    // Create empty message for AI
                    this.messages.push({ role: 'assistant', content: '' });
                    const msgIndex = this.messages.length - 1;
                    
                    // Simulated Typing Effect
                    let i = 0;
                    // Slightly random interval for natural typing feel or fixed fast interval
                    const typingInterval = setInterval(() => {
                        if (i < aiResponse.length) {
                            // Append 1-3 characters at a time for faster "generation" feel
                            const chunkSize = Math.floor(Math.random() * 2) + 1;
                            this.messages[msgIndex].content += aiResponse.substring(i, i + chunkSize);
                            i += chunkSize;
                            this.$nextTick(() => this.scrollToBottom());
                        } else {
                            // Ensure exactly the full string is there just in case
                            this.messages[msgIndex].content = aiResponse;
                            clearInterval(typingInterval);
                            this.saveChat();
                        }
                    }, 15);
                    
                } else {
                    console.error("API Error Response:", data);
                    this.messages.push({ role: 'assistant', content: "Maaf, terjadi kesalahan saat menghubungi server API (" + (data.error || 'Server error') + ")." });
                }
            } catch (err) {
                console.error("Fetch Error:", err);
                this.messages.push({ role: 'assistant', content: "Maaf, tidak dapat terhubung ke server API." });
            } finally {
                this.loading = false;
                this.saveChat();
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        clearChat() {
            if(confirm('Hapus semua riwayat percakapan?')) {
                this.messages = [];
                this.saveChat();
            }
        },

        saveChat() {
            localStorage.setItem('chatHistory', JSON.stringify(this.messages));
        },

        scrollToBottom() {
            const container = document.getElementById('chat-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },

        formatMessage(text) {
            // Basic formatting for markdown-like syntax
            if(!text) return '';
            let formatted = text
                .replace(/</g, "&lt;").replace(/>/g, "&gt;") // sanitize
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`(.*?)`/g, '<code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-sm font-mono text-pink-600 dark:text-pink-400">$1</code>');
            
            return formatted;
        }
    }));
});
</script>
@endsection
