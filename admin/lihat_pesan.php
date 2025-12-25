<?php
include 'header.php';

// support either ?id= or ?id_pesan=
$id = null;
if (isset($_GET['id'])) $id = (int)$_GET['id'];
elseif (isset($_GET['id_pesan'])) $id = (int)$_GET['id_pesan'];
if (!$id) {
    header("Location: pesan.php");
    exit();
}

// Do not attempt to update a non-existent `status` column.

// Mark message as read
$conn->query("ALTER TABLE pesan ADD COLUMN IF NOT EXISTS read_at DATETIME NULL");
$stmt_read = $conn->prepare("UPDATE pesan SET read_at = NOW() WHERE id_pesan = ? AND read_at IS NULL");
if ($stmt_read) {
    $stmt_read->bind_param("i", $id);
    $stmt_read->execute();
    $stmt_read->close();
}

// Fetch the message using the correct PK column
$stmt = $conn->prepare("SELECT * FROM pesan WHERE id_pesan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pesan = $result ? $result->fetch_assoc() : null;

// Fetch replies for this message
$replies = [];
$replies_result = $conn->query("SELECT * FROM replies WHERE id_pesan = " . (int)$id . " ORDER BY created_at ASC");
if ($replies_result) {
    while ($reply_row = $replies_result->fetch_assoc()) {
        $replies[] = $reply_row;
    }
}
?>

<div class="container mx-auto px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow overflow-hidden flex flex-col" style="height: 700px;">
        <!-- Header -->
        <div class="bg-purple-700 text-white px-4 py-3 flex items-center justify-between">
            <div>
                <h2 class="font-semibold"><?= htmlspecialchars($pesan['nama'] ?? 'Pengirim') ?></h2>
                <p class="text-xs text-purple-100"><?= htmlspecialchars($pesan['email'] ?? '') ?></p>
            </div>
            <a href="pesan.php" class="text-white hover:bg-purple-600 px-3 py-1 rounded text-sm">← Kembali</a>
        </div>

        <!-- Chat Messages -->
        <div id="chatContainer" class="flex-1 overflow-y-auto bg-gradient-to-b from-purple-50 to-white p-4 space-y-3">
            <!-- Pesan dari pengguna -->
            <div class="flex justify-start">
                <div class="max-w-xs">
                    <div class="bg-gray-200 text-gray-900 rounded-3xl px-4 py-2 mb-1">
                        <p class="text-sm leading-relaxed"><?= nl2br(htmlspecialchars($pesan['isi_pesan'] ?? '')) ?></p>
                    </div>
                    <div class="px-2">
                        <span class="text-xs text-gray-500"><?= isset($pesan['tanggal']) ? date('d M Y, H:i', strtotime($pesan['tanggal'])) : '-' ?></span>
                    </div>
                </div>
            </div>

            <!-- Balasan Admin -->
            <?php if (count($replies) > 0): ?>
                <?php foreach ($replies as $r): ?>
                <div class="flex justify-end">
                    <div class="max-w-xs">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-3xl px-4 py-2 mb-1 shadow-sm">
                            <p class="text-sm leading-relaxed"><?= nl2br(htmlspecialchars($r['balasan'])) ?></p>
                        </div>
                        <div class="flex justify-end px-2">
                            <span class="text-xs text-gray-500"><?= date('H:i', strtotime($r['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div id="newReplies"></div>
        </div>

        <!-- Input Reply -->
        <div class="border-t bg-white p-4">
            <form id="replyForm" class="flex gap-2">
                <textarea id="replyText" maxlength="2000" placeholder="Tulis balasan..." 
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 resize-none" 
                    rows="2" required></textarea>
                <button type="submit" class="bg-purple-700 text-white px-4 py-2 rounded-lg hover:bg-purple-800 transition font-semibold">
                    ➤
                </button>
            </form>
            <p id="replyStatus" class="text-xs text-gray-600 mt-2"></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<style>
    #chatContainer::-webkit-scrollbar {
        width: 6px;
    }
    #chatContainer::-webkit-scrollbar-track {
        background: transparent;
    }
    #chatContainer::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }
</style>

<script>
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function scrollToBottom() {
    const container = document.getElementById('chatContainer');
    container.scrollTop = container.scrollHeight;
}

document.getElementById('replyForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const replyText = document.getElementById('replyText').value.trim();
    const statusEl = document.getElementById('replyStatus');
    const submitBtn = e.target.querySelector('button[type="submit"]');
    
    if (!replyText) {
        statusEl.textContent = 'Balasan tidak boleh kosong';
        statusEl.style.color = 'red';
        return;
    }
    
    submitBtn.disabled = true;
    statusEl.textContent = 'Mengirim...';
    
    try {
        const formData = new FormData();
        formData.append('id_pesan', <?= (int)$id ?>);
        formData.append('reply', replyText);
        
        const res = await fetch('reply_pesan.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await res.json();
        if (data.success) {
            statusEl.textContent = 'Balasan terkirim ✓';
            statusEl.style.color = 'green';
            document.getElementById('replyText').value = '';
            
            // Add new reply to chat
            const newReplyDiv = document.createElement('div');
            newReplyDiv.className = 'flex justify-end';
            newReplyDiv.innerHTML = `
                <div class="max-w-xs">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-3xl px-4 py-2 mb-1 shadow-sm">
                        <p class="text-sm leading-relaxed">${escapeHtml(replyText)}</p>
                    </div>
                    <div class="flex justify-end px-2">
                        <span class="text-xs text-gray-500">${new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})}</span>
                    </div>
                </div>
            `;
            document.getElementById('newReplies').appendChild(newReplyDiv);
            scrollToBottom();
            
            setTimeout(() => statusEl.textContent = '', 2000);
        } else {
            statusEl.textContent = 'Error: ' + (data.error || 'Gagal');
            statusEl.style.color = 'red';
        }
    } catch (err) {
        statusEl.textContent = 'Error: ' + err.message;
        statusEl.style.color = 'red';
    } finally {
        submitBtn.disabled = false;
    }
});

scrollToBottom();
</script>
