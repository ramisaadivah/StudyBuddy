<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-800 dark:text-purple-300 leading-tight">
            Chat with {{ $user->name }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-4 space-y-4 rounded-lg bg-purple-50 dark:bg-purple-900
                shadow-lg border border-purple-300 dark:border-purple-700"
         x-data="chatApp({{ $conversation->id }}, {{ auth()->id() }})"
         x-init="init()"
         role="region" aria-live="polite">

        <div class="border rounded h-96 overflow-y-auto p-4 space-y-3 bg-white dark:bg-purple-800"
             x-ref="messagesContainer" role="list" aria-label="Messages">

            <template x-for="msg in messages" :key="msg.id">
                <div :class="{'text-right': msg.sender_id === userId, 'text-left': msg.sender_id !== userId}"
                     class="mb-2">

                    <div class="inline-block max-w-xs p-3 rounded-lg shadow"
                         :class="msg.sender_id === userId 
                                ? 'bg-purple-400 dark:bg-purple-600 text-purple-900 dark:text-white' 
                                : 'bg-purple-200 dark:bg-purple-800 text-purple-900 dark:text-purple-300'">
                        <template x-if="msg.message">
                            <p x-text="msg.message"></p>
                        </template>

                        <template x-if="msg.media_url">
                            <div class="mt-2">
                                <img x-show="msg.media_type.startsWith('image')" :src="msg.media_url" class="max-w-xs rounded" />
                                <video x-show="msg.media_type.startsWith('video')" controls class="max-w-xs rounded">
                                    <source :src="msg.media_url" :type="msg.media_type" />
                                </video>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <form @submit.prevent="sendMessage" class="flex items-center space-x-2">
            <input type="text" x-model="newMessage" placeholder="Type your message..."
                   class="flex-grow rounded border px-2 py-1 dark:bg-purple-700 dark:text-white" />

            <input type="file" class="hidden" x-ref="fileInput" @change="handleFile" />
            <button type="button" @click="$refs.fileInput.click()">📎</button>

            <button type="submit" :disabled="!newMessage && !selectedFile" class="bg-purple-700 text-white px-4 py-1 rounded">
                Send
            </button>
        </form>
    </div>

    <script>
        function chatApp(conversationId, userId) {
            return {
                conversationId,
                userId,
                messages: @json($messages),
                newMessage: '',
                selectedFile: null,

                init() {
                    this.$nextTick(() => this.scrollToBottom());
                },

                scrollToBottom() {
                    this.$refs.messagesContainer.scrollTop = this.$refs.messagesContainer.scrollHeight;
                },

                handleFile(event) {
                    this.selectedFile = event.target.files[0];
                },

                async sendMessage() {
                    if (!this.newMessage.trim() && !this.selectedFile) return;

                    const formData = new FormData();
                    formData.append('conversation_id', this.conversationId);
                    formData.append('message', this.newMessage.trim());
                    if (this.selectedFile) formData.append('media', this.selectedFile);

                    try {
                        const res = await fetch('{{ route("chat.send") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: formData
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            alert(data.error || 'Failed to send message');
                            return;
                        }

                        this.messages.push(data);
                        this.newMessage = '';
                        this.selectedFile = null;
                        this.$refs.fileInput.value = null;
                        this.$nextTick(() => this.scrollToBottom());
                    } catch (err) {
                        alert('Network or server error occurred while sending message');
                    }
                }
            }
        }
    </script>
</x-app-layout>





