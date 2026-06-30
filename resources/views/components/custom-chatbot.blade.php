@if(config('services.custom_chatbot.enabled'))
    <div x-data="customChatWidget()" class="fixed bottom-6 right-6 z-[9999] font-sans">
        <!-- Floating chat bubble button -->
        <button @click="toggle()" 
                class="bg-[#1063e9] hover:bg-[#0d54c8] text-white p-4 rounded-full shadow-2xl hover:scale-105 transition-all duration-300 flex items-center justify-center focus:outline-none cursor-pointer border-none"
                style="box-shadow: 0 10px 25px -5px rgba(16, 99, 233, 0.4);">
            <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Chat window container -->
        <div x-show="open" x-cloak 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95"
             class="absolute bottom-16 right-0 w-[380px] sm:w-[400px] h-[550px] bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-3xl shadow-2xl overflow-hidden flex flex-col"
             style="box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.25);">
            
            <!-- Chat Header -->
            <div class="bg-[#1063e9] text-white p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-xl shadow-inner">🤖</div>
                    <div>
                        <h3 class="font-extrabold text-sm tracking-wide">AI Support Bot</h3>
                        <p class="text-[10px] text-blue-100 flex items-center gap-1.5 mt-0.5">
                            <span class="w-2 h-2 bg-emerald-400 rounded-full animate-ping"></span>
                            Online • Phản hồi ngay
                        </p>
                    </div>
                </div>
                <!-- Trash/Clear button and Close button -->
                <div class="flex items-center gap-2">
                    <button @click="clearChat()" class="text-white/80 hover:text-white p-1.5 hover:bg-white/10 rounded-lg transition cursor-pointer" title="Xóa cuộc trò chuyện">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Tabs Bar -->
            <div class="flex border-b border-gray-150 dark:border-gray-800 bg-white dark:bg-gray-900 shrink-0 text-xs font-bold">
                <!-- Chat AI Tab -->
                <button @click="activeTab = 'ai'" 
                        :class="activeTab === 'ai' ? 'text-[#1063e9] border-[#1063e9]' : 'text-gray-400 border-transparent hover:text-gray-650'" 
                        class="flex-1 py-3 text-center border-b-2 transition duration-200 cursor-pointer flex items-center justify-center gap-1.5 focus:outline-none">
                    🤖 Chat AI
                </button>
                <!-- CSKH Tab -->
                <button @click="activeTab = 'cskh'" 
                        :class="activeTab === 'cskh' ? 'text-[#1063e9] border-[#1063e9]' : 'text-gray-400 border-transparent hover:text-gray-650'" 
                        class="flex-1 py-3 text-center border-b-2 transition duration-200 cursor-pointer flex items-center justify-center gap-1.5 focus:outline-none">
                    🎧 CSKH
                </button>
            </div>

            <!-- Chat AI Tab View -->
            <div x-show="activeTab === 'ai'" class="flex-1 flex flex-col overflow-hidden">
                <!-- Message List -->
                <div class="flex-1 p-4 overflow-y-auto space-y-4 bg-gray-50 dark:bg-gray-950 flex flex-col" id="custom-chat-messages">
                    <template x-for="msg in messages">
                        <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                            <div class="flex items-start gap-2 max-w-[85%]">
                                <!-- Avatar for Bot -->
                                <div x-show="msg.role === 'model'" class="w-6 h-6 rounded-full bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">🤖</div>
                                
                                <!-- Chat Bubble -->
                                <div :class="msg.role === 'user' ? 'bg-[#1063e9] text-white rounded-tr-none' : 'bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border border-gray-150 dark:border-gray-800 rounded-tl-none'"
                                     class="rounded-2xl px-4 py-2.5 text-xs shadow-sm leading-relaxed whitespace-pre-wrap select-text"
                                     x-html="parseMarkdown(msg.text)">
                                </div>
                            </div>
                        </div>
                    </template>
                    <!-- Loading indicator -->
                    <div x-show="loading" class="flex justify-start">
                        <div class="flex items-start gap-2 max-w-[85%]">
                            <div class="w-6 h-6 rounded-full bg-[#1063e9]/10 text-[#1063e9] flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">🤖</div>
                            <div class="bg-white dark:bg-gray-800 text-gray-400 border border-gray-150 dark:border-gray-800 rounded-2xl rounded-tl-none px-4 py-3 text-xs shadow-sm flex items-center gap-1.5">
                                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></span>
                                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.15s"></span>
                                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.3s"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input Bar -->
                <form @submit.prevent="sendMessage()" class="p-3.5 border-t border-gray-150 dark:border-gray-800 bg-white dark:bg-gray-900 flex gap-2 items-center">
                    <input type="text" x-model="input" placeholder="Nhập câu hỏi của bạn..." 
                           class="flex-1 px-4 py-2.5 text-xs bg-gray-100 dark:bg-gray-800 border-none rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-855 dark:text-white" required>
                    <button type="submit" :disabled="loading" 
                            class="bg-[#1063e9] hover:bg-[#0d54c8] disabled:opacity-50 text-white w-9 h-9 rounded-full flex items-center justify-center transition cursor-pointer border-none shrink-0">
                        <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- CSKH Tab View -->
            <div x-show="activeTab === 'cskh'" x-cloak class="flex-1 p-6 bg-gray-50 dark:bg-gray-950 flex flex-col items-center justify-center text-center space-y-6">
                <!-- Support icon -->
                <div class="w-16 h-16 bg-[#1063e9] text-white rounded-full flex items-center justify-center shadow-lg shadow-blue-500/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                
                <div class="space-y-1">
                    <h4 class="font-extrabold text-gray-900 dark:text-white text-base">Liên hệ CSKH</h4>
                    <p class="text-xs text-gray-450 dark:text-gray-400">Đội ngũ luôn sẵn sàng hỗ trợ bạn! 💪<br>Chọn kênh liên hệ phù hợp nhé.</p>
                </div>

                <!-- Contact channels -->
                <div class="w-full space-y-3">
                    <!-- Messenger Link -->
                    <a href="https://www.facebook.com/nguyen.hai.645900" target="_blank" 
                       class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 border border-gray-150 dark:border-gray-800/80 rounded-2xl shadow-sm hover:shadow-md hover:scale-[1.01] transition-all group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 2C6.477 2 2 6.145 2 11.26c0 2.913 1.455 5.518 3.738 7.21v3.52c0 .245.247.41.467.314l3.896-1.7a9.92 9.92 0 001.9.196c5.523 0 10-4.146 10-9.26C22 6.145 17.523 2 12 2zm1.096 12.01l-2.046-2.185-3.99 2.185 4.388-4.654 2.096 2.184 3.94-2.184-4.388 4.654z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <span class="block font-bold text-xs text-gray-805 dark:text-white">Messenger</span>
                                <span class="block text-[10px] text-gray-400 dark:text-gray-500">Facebook Messenger</span>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>

                    <!-- Zalo Link -->
                    <a href="https://zalo.me/0398590088" target="_blank" 
                       class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 border border-gray-150 dark:border-gray-800/80 rounded-2xl shadow-sm hover:shadow-md hover:scale-[1.01] transition-all group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-600 flex items-center justify-center group-hover:bg-sky-500 group-hover:text-white transition">
                                <span class="font-extrabold text-xs tracking-tight">Zalo</span>
                            </div>
                            <div class="text-left">
                                <span class="block font-bold text-xs text-gray-805 dark:text-white">Zalo Hỗ Trợ</span>
                                <span class="block text-[10px] text-gray-400 dark:text-gray-500">Hotline: 0398590088</span>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- CSKH Footer -->
                <div class="text-[10px] text-gray-400 flex items-center gap-1">
                    <span class="text-amber-500">⚡</span> Thường phản hồi trong vài phút
                </div>
            </div>
        </div>
    </div>

    <script>
    function customChatWidget() {
        const GREETING_MESSAGE = "Yo! 👋 Mình là bot hỗ trợ của học viện **CRM Hainv**.\nBạn cần hỏi về khóa học Phục hồi chức năng đột quỵ, nhi khoa hay có câu hỏi gì cứ gửi nha! Mình giải đáp được hết! 😎";
        
        // Try to load existing chat from localStorage
        let savedMessages = null;
        try {
            const stored = localStorage.getItem('thienungdao_chat_messages');
            if (stored) {
                savedMessages = JSON.parse(stored);
            }
        } catch (e) {}

        return {
            open: false,
            activeTab: 'ai',
            input: '',
            loading: false,
            messages: savedMessages || [
                { role: 'model', text: GREETING_MESSAGE }
            ],
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.scrollToBottom();
                }
            },
            async sendMessage() {
                if (!this.input.trim() || this.loading) return;
                
                const userText = this.input;
                this.messages.push({ role: 'user', text: userText });
                this.input = '';
                this.loading = true;
                this.scrollToBottom();
                
                // Save progress to local storage
                this.saveChat();

                // Format messages history for backend
                const formattedHistory = this.messages.map(msg => ({
                    role: msg.role,
                    text: msg.text
                }));

                try {
                    const response = await fetch('/api/ai/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ messages: formattedHistory })
                    });
                    
                    const data = await response.json();
                    this.messages.push({ role: 'model', text: data.reply || 'Hệ thống bận.' });
                } catch (error) {
                    this.messages.push({ role: 'model', text: '😥 Có lỗi kết nối xảy ra. Vui lòng kiểm tra kết nối mạng của bạn!' });
                } finally {
                    this.loading = false;
                    this.scrollToBottom();
                    this.saveChat();
                }
            },
            clearChat() {
                if (confirm('Bạn có muốn xóa toàn bộ lịch sử trò chuyện không?')) {
                    this.messages = [
                        { role: 'model', text: GREETING_MESSAGE }
                    ];
                    localStorage.removeItem('thienungdao_chat_messages');
                    this.scrollToBottom();
                }
            },
            saveChat() {
                try {
                    localStorage.setItem('thienungdao_chat_messages', JSON.stringify(this.messages));
                } catch (e) {}
            },
            scrollToBottom() {
                this.$nextTick(() => {
                    const container = document.getElementById('custom-chat-messages');
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            },
            parseMarkdown(text) {
                if (!text) return '';
                
                // Escape HTML first to prevent XSS
                let html = text
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;");
                
                // Bold **text**
                html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                
                // Bullet points
                // Match lines starting with "-" or "*"
                const lines = html.split('\n');
                const processedLines = lines.map(line => {
                    const bulletMatch = line.match(/^\s*[-*]\s+(.*)$/);
                    if (bulletMatch) {
                        return `<div class="flex items-start gap-1.5 mt-1 ml-2"><span class="text-[#1063e9]">•</span><span>${bulletMatch[1]}</span></div>`;
                    }
                    return line;
                });
                html = processedLines.join('<br>');
                
                // Links [text](url)
                html = html.replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" class="text-[#1063e9] hover:underline font-bold transition-all inline-flex items-center gap-0.5">$1 <svg class="w-3 h-3 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg></a>');
                
                return html;
            }
        }
    }
    </script>
@endif
