@if(config('chat.enabled'))
<div id="ai-assistant" class="fixed bottom-4 right-4 z-50">
    <div id="ai-button" onclick="toggleChat()" class="w-14 h-14 rounded-full bg-primary text-white shadow-lg hover:shadow-xl hover:bg-primary-600 transition-all flex items-center justify-center cursor-pointer">
        <svg id="ai-chat-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/></svg>
        <svg id="ai-close-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </div>

    <div id="ai-panel" class="absolute bottom-16 right-0 bg-white rounded-2xl shadow-2xl border border-gray-200 w-[360px] max-w-[90vw] overflow-hidden" style="max-height:520px;display:none;">
        <div class="flex items-center justify-between px-4 py-3 bg-primary text-white">
            <div class="flex items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span class="font-bold text-sm">AI Assistant</span>
            </div>
            <button onclick="toggleChat()" class="text-white text-opacity-80 hover:text-opacity-100 p-0.5 cursor-pointer bg-transparent border-0">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div id="ai-messages" class="p-4 overflow-y-auto space-y-3" style="height:360px;">
            <div class="text-center text-xs text-gray-400 py-2">
                Halo! Ada yang bisa saya bantu tentang bahan bangunan?
            </div>
        </div>

        <div class="border-t border-gray-100 p-3 flex gap-2">
            <input id="ai-input" type="text" placeholder="Tanyakan sesuatu..." class="flex-1 px-3 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" onkeydown="if(event.key==='Enter')sendAI()">
            <button id="ai-send" onclick="sendAI()" class="px-3 py-2 bg-primary text-white rounded-xl hover:bg-primary-600 transition-colors text-sm font-semibold flex items-center gap-1 cursor-pointer border-0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>
</div>

<script>
var aiOpen = false;
var aiLoading = false;

function toggleChat() {
    aiOpen = !aiOpen;
    document.getElementById('ai-panel').style.display = aiOpen ? 'block' : 'none';
    document.getElementById('ai-chat-icon').style.display = aiOpen ? 'none' : 'block';
    document.getElementById('ai-close-icon').style.display = aiOpen ? 'block' : 'none';
    if (aiOpen) document.getElementById('ai-input').focus();
}

function addAIMessage(role, content) {
    var box = document.getElementById('ai-messages');
    var div = document.createElement('div');
    if (role === 'user') {
        div.className = 'flex justify-end mb-2';
        div.innerHTML = '<div class="bg-primary text-white text-sm px-3 py-2 rounded-2xl rounded-br-sm max-w-[80%]">' + escapeHTML(content) + '</div>';
    } else {
        div.className = 'flex justify-start mb-2';
        div.innerHTML = '<div class="bg-gray-100 text-gray-800 text-sm px-3 py-2 rounded-2xl rounded-bl-sm max-w-[80%]">' + content + '</div>';
    }
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
}

function showAILoading() {
    var box = document.getElementById('ai-messages');
    var div = document.createElement('div');
    div.id = 'ai-loading';
    div.className = 'flex justify-start mb-2';
    div.innerHTML = '<div class="bg-gray-100 text-gray-500 text-sm px-3 py-2 rounded-2xl rounded-bl-sm flex items-center gap-1">'
        + '<span class="w-1.5 h-1.5 bg-gray-400 rounded-full" style="display:inline-block;animation:bounce 1s infinite;animation-delay:0ms"></span>'
        + '<span class="w-1.5 h-1.5 bg-gray-400 rounded-full" style="display:inline-block;animation:bounce 1s infinite;animation-delay:150ms"></span>'
        + '<span class="w-1.5 h-1.5 bg-gray-400 rounded-full" style="display:inline-block;animation:bounce 1s infinite;animation-delay:300ms"></span>'
        + '</div>';
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
}

function hideAILoading() {
    var el = document.getElementById('ai-loading');
    if (el) el.remove();
}

function escapeHTML(str) {
    var d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function sendAI() {
    if (aiLoading) return;
    var input = document.getElementById('ai-input');
    var msg = input.value.trim();
    if (!msg) return;

    addAIMessage('user', msg);
    input.value = '';
    aiLoading = true;
    document.getElementById('ai-send').disabled = true;
    showAILoading();

    fetch('{{ route("ai.chat") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ message: msg }),
    })
    .then(function(r) { return r.json(); })
    .then(function(json) {
        hideAILoading();
        if (json.error) {
            addAIMessage('assistant', '<span class="text-red-500">' + escapeHTML(json.error) + '</span>');
        } else {
            addAIMessage('assistant', json.reply.replace(/\n/g, '<br>'));
        }
    })
    .catch(function() {
        hideAILoading();
        addAIMessage('assistant', '<span class="text-red-500">Koneksi gagal. Coba lagi.</span>');
    })
    .finally(function() {
        aiLoading = false;
        document.getElementById('ai-send').disabled = false;
        document.getElementById('ai-input').focus();
    });
}

(function(){
    var s = document.createElement('style');
    s.textContent = '@keyframes bounce{0%,100%{opacity:0.3}50%{opacity:1}}';
    document.head.appendChild(s);
})();
</script>
@endif
