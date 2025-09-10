<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-green-900 dark:text-green-200 leading-tight">
            Group Chat: {{ $group->name }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto p-5 rounded shadow-lg bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700">
        <!-- Members list with remove buttons -->
        <div class="mb-6">
            <h3 class="text-green-800 dark:text-green-100 font-semibold mb-2">Members:</h3>
            <div id="member-list" class="flex flex-wrap gap-3">
                @foreach ($members as $member)
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-green-200 text-green-900 dark:bg-green-700 dark:text-green-50">
                        <span>{{ $member->name }}</span>
                        @if ($member->id !== auth()->id())
                            <button 
                                onclick="removeUser({{ $member->id }})"
                                class="text-red-600 hover:text-red-800 dark:text-red-300 dark:hover:text-red-500 font-bold"
                                title="Remove this member">
                                &times;
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Add members form -->
        <div class="mb-6">
            <h3 class="text-green-800 dark:text-green-100 font-semibold mb-2">Add Members:</h3>
            <form id="add-user-form" action="{{ route('groupchats.addUser', $group) }}" method="POST" class="flex gap-3">
                @csrf
                <select name="user_ids[]" id="user-select" multiple required
                        class="flex-1 rounded border-green-300 dark:border-green-600 bg-green-50 dark:bg-green-700 text-green-900 dark:text-green-50 px-3 py-2 focus:ring focus:ring-green-200 dark:focus:ring-green-600">
                    @foreach($allUsers as $user)
                        @if(!in_array($user->id, $members->pluck('id')->toArray()))
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endif
                    @endforeach
                </select>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow transition">Add</button>
            </form>
        </div>

        <!-- Chat messages -->
        <div id="chat-messages" class="h-72 overflow-y-auto p-4 rounded bg-green-100 dark:bg-green-800 border border-green-200 dark:border-green-700 mb-4">
            @foreach ($messages as $message)
                <div class="mb-3">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-green-700 dark:text-green-200">{{ $message->sender->name }}:</span>
                        <span class="text-xs text-green-600 dark:text-green-300">{{ $message->created_at->format('H:i') }}</span>
                    </div>
                    <div class="mt-1">
                        @if ($message->message)
                            <span class="block text-green-900 dark:text-green-50">{{ $message->message }}</span>
                        @endif
                        @if ($message->media_url)
                            @if(str_starts_with($message->media_type, 'image'))
                                <img src="{{ $message->media_url }}" class="mt-2 rounded shadow max-h-40 border border-green-300 dark:border-green-700" />
                            @elseif(str_starts_with($message->media_type, 'video'))
                                <video src="{{ $message->media_url }}" controls class="mt-2 rounded shadow max-h-40 border border-green-300 dark:border-green-700"></video>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Send message form -->
        <form id="send-msg-form" action="{{ route('groupchats.sendMessage', $group) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3">
            @csrf
            <input type="text" name="message" placeholder="Type a message..." autocomplete="off" class="flex-1 rounded border-green-300 dark:border-green-600 bg-green-50 dark:bg-green-700 text-green-900 dark:text-green-50 px-3 py-2 focus:ring focus:ring-green-200 dark:focus:ring-green-600" />
            <input type="file" name="media" accept="image/*,video/*" class="block text-green-700 dark:text-green-200" />
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow transition">Send</button>
        </form>
    </div>

    <script>
        // Add members via AJAX
        document.getElementById('add-user-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    body: formData
                });

                const data = await res.json();
                if (!res.ok || data.error) {
                    alert(data.error || 'Failed to add members.');
                    return;
                }

                // Append each added user to member list
                const memberList = document.getElementById('member-list');
                data.added_users.forEach(user => {
                    const memberDiv = document.createElement('div');
                    memberDiv.className = "flex items-center gap-2 px-3 py-1 rounded-full bg-green-200 text-green-900 dark:bg-green-700 dark:text-green-50";
                    memberDiv.innerHTML = `
                        <span>${user.name}</span>
                        <button onclick="removeUser(${user.id})" class="text-red-600 hover:text-red-800 dark:text-red-300 dark:hover:text-red-500 font-bold" title="Remove this member">&times;</button>
                    `;
                    memberList.appendChild(memberDiv);

                    // Remove from select dropdown
                    const option = document.querySelector(`#user-select option[value="${user.id}"]`);
                    if (option) option.remove();
                });

                form.reset();
            } catch (err) {
                alert('Request failed. Please try again.');
                console.error(err);
            }
        });

        // Remove user via AJAX
        async function removeUser(userId) {
            if (!confirm('Remove this user from the group?')) return;

            const url = `{{ url('groupchats/'.$group->id.'/remove-user') }}/${userId}`;
            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
                });

                const data = await res.json();
                if (!res.ok || data.error) {
                    alert(data.error || 'Failed to remove user.');
                    return;
                }

                // Remove from member list UI
                const memberList = document.getElementById('member-list');
                [...memberList.children].forEach(div => {
                    if (div.innerText.includes(data.removed_user.name)) {
                        div.remove();
                    }
                });

                // Add user back to dropdown
                const select = document.getElementById('user-select');
                const opt = document.createElement('option');
                opt.value = data.removed_user.id;
                opt.text = data.removed_user.name;
                select.appendChild(opt);
            } catch (err) {
                alert('Request failed. Please try again.');
                console.error(err);
            }
        }

        // Send messages via AJAX (existing)
        document.getElementById('send-msg-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    body: formData
                });

                if (!res.ok) throw new Error('Server error');
                const data = await res.json();
                if (data.error) { alert(data.error); return; }

                const chatMsgDiv = document.createElement('div');
                chatMsgDiv.className = 'mb-3';
                chatMsgDiv.innerHTML = `
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-green-700 dark:text-green-200">${data.sender.name}:</span>
                        <span class="text-xs text-green-600 dark:text-green-300">${(new Date(data.created_at)).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                    </div>
                    <div class="mt-1">
                        ${data.message ? `<span class="block text-green-900 dark:text-green-50">${data.message}</span>` : ''}
                        ${data.media_url ? (
                            data.media_type.startsWith('image') ?
                            `<img src="${data.media_url}" class="mt-2 rounded shadow max-h-40 border border-green-300 dark:border-green-700" />` :
                            `<video src="${data.media_url}" controls class="mt-2 rounded shadow max-h-40 border border-green-300 dark:border-green-700"></video>`
                        ) : ''}
                    </div>
                `;
                const chatWindow = document.getElementById('chat-messages');
                chatWindow.appendChild(chatMsgDiv);
                chatWindow.scrollTop = chatWindow.scrollHeight;
                form.reset();
            } catch (err) {
                alert('Failed to send message. Please try again.');
                console.error(err);
            }
        });
    </script>
</x-app-layout>





