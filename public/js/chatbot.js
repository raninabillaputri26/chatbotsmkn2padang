// ======== KONFIGURASI UTAMA ========
const BOT_GREETING = "Hai! Ada yang bisa DUO bantu?";

// ======== EVENT LOAD =========
window.addEventListener('DOMContentLoaded', function() {
    loadChatHistory();
});

// ======== EVENT SUBMIT =========
document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    sendQ();
});

// ======== KIRIM PERTANYAAN =========
async function sendQ() {
    const qEl = document.getElementById('q');
    const q = qEl.value.trim();
    if (!q) return;

    appendUser(q);
    saveToHistory('user', q);
    qEl.value = '';

    // Animasi loading
    const typingEl = document.createElement('div');
    typingEl.className = 'typing';
    typingEl.innerHTML = '<span></span><span></span><span></span>';
    document.getElementById('chat-window').appendChild(typingEl);
    const chatWindow = document.getElementById('chat-window');
    chatWindow.scrollTop = chatWindow.scrollHeight;

    try {
        const fd = new FormData();
        fd.append('question', q);

        const resp = await fetch('/ask', { method: 'POST', body: fd });
        const j = await resp.json();

        typingEl.remove();

        if (j.status && j.answer) {
            appendBot(j.answer);
            saveToHistory('bot', j.answer);
        } else {
            appendBot('Terjadi kesalahan. Coba lagi.');
            saveToHistory('bot', 'Terjadi kesalahan. Coba lagi.');
        }
    } catch (err) {
        typingEl.remove();
        appendBot('Error koneksi ke server.');
        saveToHistory('bot', 'Error koneksi ke server.');
        console.error(err);
    }
}

// ======== BUBBLE USER =========
function appendUser(text) {
    const w = document.getElementById('chat-window');
    const el = document.createElement('div');
    el.className = 'user-message';
    el.innerText = text;
    w.appendChild(el);
    w.scrollTop = w.scrollHeight;
}

// ======== BUBBLE BOT =========
function appendBot(text) {
    const w = document.getElementById('chat-window');
    const el = document.createElement('div');
    el.className = 'bot-message';
    el.innerText = text;
    w.appendChild(el);
    w.scrollTop = w.scrollHeight;
}

// ======== SIMPAN RIWAYAT =========
function saveToHistory(sender, message) {
    let history = JSON.parse(localStorage.getItem('chatHistory')) || [];
    history.push({ sender, message });
    localStorage.setItem('chatHistory', JSON.stringify(history));
}

// ======== MUAT RIWAYAT =========
function loadChatHistory() {
    const history = JSON.parse(localStorage.getItem('chatHistory')) || [];
    const w = document.getElementById('chat-window');
    w.innerHTML = '';

    history.forEach(item => {
        const el = document.createElement('div');
        el.className = item.sender === 'user' ? 'user-message' : 'bot-message';
        el.innerText = item.message;
        w.appendChild(el);
    });

    w.scrollTop = w.scrollHeight;

    if (history.length === 0) {
        appendBot(BOT_GREETING);
    }
}

// ======== HAPUS CHAT =========
function clearChat() {
    localStorage.removeItem('chatHistory');
    const w = document.getElementById('chat-window');
    w.innerHTML = '';
    appendBot(BOT_GREETING);
}

// ======== EVENT HAPUS =========
document.getElementById('clear-chat').addEventListener('click', clearChat);
