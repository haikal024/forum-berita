<?php include_once('header.php'); ?>
<main class="container mx-auto px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow overflow-hidden flex flex-col" style="height: 600px;">
        <!-- Header Chat -->
        <div class="bg-purple-700 text-white px-4 py-3 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-lg">Chat Publik</h2>
                <p class="text-xs text-purple-100">Forum Berita</p>
            </div>
            <span id="onlineStatus" class="text-xs bg-green-500 px-2 py-1 rounded-full">● Online</span>
        </div>

        <!-- Chat Box -->
        <div id="chatBox" class="flex-1 overflow-y-auto bg-gradient-to-b from-purple-50 to-white p-4">
            <div id="messages" class="space-y-2"></div>
        </div>

        <!-- Input Area -->
        <div class="border-t bg-white p-4">
            <form id="chatForm" class="flex gap-2">
                <input id="nameInput" type="text" maxlength="100" placeholder="Nama (opsional)" 
                    class="flex-shrink-0 w-32 px-3 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-purple-500" />
                <div class="flex-1 flex gap-2">
                    <input id="msgInput" type="text" maxlength="2000" placeholder="Ketik pesan..." 
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-purple-500" />
                    <button id="sendBtn" type="submit" class="bg-purple-700 text-white px-4 py-2 rounded-full hover:bg-purple-800 transition font-semibold text-sm">
                        ➤
                    </button>
                </div>
            </form>
            <p id="statusText" class="text-xs text-gray-500 mt-2 text-center">Terhubung</p>
        </div>
    </div>
</main>

<?php include_once('footer.php'); ?>

<style>
    #chatBox::-webkit-scrollbar {
        width: 6px;
    }
    #chatBox::-webkit-scrollbar-track {
        background: transparent;
    }
    #chatBox::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }
    #chatBox::-webkit-scrollbar-thumb:hover {
        background: #999;
    }
</style>

<script>
(() => {
    const messagesEl = document.getElementById('messages');
    const chatBox = document.getElementById('chatBox');
    const form = document.getElementById('chatForm');
    const nameInput = document.getElementById('nameInput');
    const msgInput = document.getElementById('msgInput');
    const statusText = document.getElementById('statusText');
    const sendBtn = document.getElementById('sendBtn');
    let lastId = 0;
    let userNames = {}; // Store user names for consistency

    function addMessage(m) {
        const isAdmin = m.name && m.name.includes('Admin');
        const wrap = document.createElement('div');
        wrap.className = 'flex ' + (isAdmin ? 'justify-start' : 'justify-end');
        
        // Get consistent name color for user
        let nameKey = m.name || 'Anonim';
        if (!userNames[nameKey]) {
            const colors = ['bg-blue-100', 'bg-green-100', 'bg-pink-100', 'bg-yellow-100', 'bg-orange-100'];
            userNames[nameKey] = colors[Object.keys(userNames).length % colors.length];
        }
        
        if (isAdmin) {
            // Admin message - left side, gray
            wrap.innerHTML = `
                <div class="max-w-xs">
                    <div class="bg-gray-200 text-gray-900 rounded-3xl px-4 py-2 mb-1">
                        <p class="text-sm leading-relaxed">${escapeHtml(m.message)}</p>
                    </div>
                    <div class="flex items-center gap-2 px-2">
                        <span class="text-xs font-bold text-blue-700">🔹 Admin</span>
                        <span class="text-xs text-gray-500">${formatTime(m.created_at)}</span>
                    </div>
                </div>
            `;
        } else {
            // User message - right side, purple/green
            wrap.innerHTML = `
                <div class="max-w-xs">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-3xl px-4 py-2 mb-1 shadow-sm">
                        <p class="text-xs font-semibold mb-1 opacity-90">${escapeHtml(m.name || 'Anonim')}</p>
                        <p class="text-sm leading-relaxed">${escapeHtml(m.message)}</p>
                    </div>
                    <div class="flex justify-end px-2">
                        <span class="text-xs text-gray-500">${formatTime(m.created_at)}</span>
                    </div>
                </div>
            `;
        }
        
        messagesEl.appendChild(wrap);
        lastId = Math.max(lastId, parseInt(m.id));
    }

    function formatTime(dateStr) {
        const date = new Date(dateStr);
        const hours = String(date.getHours()).padStart(2, '0');
        const mins = String(date.getMinutes()).padStart(2, '0');
        return `${hours}:${mins}`;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function scrollBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    async function fetchMessages() {
        try {
            const res = await fetch('chat_fetch.php?after_id=' + lastId);
            if (!res.ok) throw new Error('Fetch error');
            const data = await res.json();
            if (Array.isArray(data.messages) && data.messages.length) {
                data.messages.forEach(addMessage);
                scrollBottom();
            }
            statusText.textContent = '● Terhubung';
            statusText.style.color = '#22c55e';
        } catch (err) {
            statusText.textContent = '⊘ Offline - coba lagi';
            statusText.style.color = '#ef4444';
        }
    }

    async function sendMessage(e) {
        e.preventDefault();
        const name = nameInput.value.trim() || 'Anonim';
        const message = msgInput.value.trim();
        if (!message) return;
        sendBtn.disabled = true;
        try {
            const formData = new FormData();
            formData.append('name', name);
            formData.append('message', message);
            const res = await fetch('chat_send.php', { method: 'POST', body: formData });
            const json = await res.json();
            if (json.success && json.message) {
                addMessage(json.message);
                msgInput.value = '';
                scrollBottom();
            } else {
                alert('Gagal: ' + (json.error || 'Unknown error'));
            }
        } catch (err) {
            alert('Error: ' + err.message);
        } finally {
            sendBtn.disabled = false;
        }
    }

    form.addEventListener('submit', sendMessage);
    msgInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit'));
        }
    });

    // Initial load and polling
    fetchMessages();
    setInterval(fetchMessages, 2000);
})();
</script>