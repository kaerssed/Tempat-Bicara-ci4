let isSendingChat = false;

// =====================================================================
// 1. TEMAN CERITA AI (SORA)
// =====================================================================
function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function syncProgressWithActivity(progress, fallbackActivity = null) {
    if (!progress && !fallbackActivity) return;

    const payload = (typeof progress === 'object' && progress !== null)
        ? { ...progress }
        : {};

    if (fallbackActivity) {
        payload.activity = fallbackActivity;
    }

    if (typeof window.updateExpUI === 'function') {
        window.updateExpUI(payload);
    }
}

function appendChatBubble(sender, text, timestamp = null) {
    const chatBox = document.getElementById('chat-box');
    const wrapper = document.createElement('div');
    wrapper.className = 'flex flex-col mb-3 w-full';

    const timeText = timestamp || new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
    const timeEl = document.createElement('span');
    timeEl.className = sender === 'user'
        ? 'text-[10px] text-stone-400 mb-1 self-end mr-1'
        : 'text-[10px] text-stone-400 mb-1 self-start ml-11';
    timeEl.textContent = timeText;
    wrapper.appendChild(timeEl);

    const row = document.createElement('div');
    row.className = sender === 'user'
        ? 'flex justify-end w-full'
        : 'flex justify-start items-start gap-2.5 w-full';

    if (sender === 'ai') {
        const avatar = document.createElement('img');
        avatar.src = 'assets/sora_3d.jpg';
        avatar.alt = 'Sora';
        avatar.className = 'w-8 h-8 rounded-full object-cover border border-stone-200 bg-pink-100 flex-shrink-0';
        row.appendChild(avatar);
    }

    const bubble = document.createElement('div');
    bubble.className = sender === 'user'
        ? 'bg-terracotta-500 text-white text-xs md:text-sm px-4 py-3 rounded-2xl rounded-br-sm max-w-[82%] leading-relaxed shadow-2xs'
        : 'bg-sage-50 border border-sage-100 text-stone-800 text-xs md:text-sm px-4 py-3 rounded-2xl rounded-bl-sm max-w-[85%] whitespace-pre-line leading-relaxed';

    bubble.innerHTML = escapeHtml(text).replace(/\n/g, '<br>');
    row.appendChild(bubble);

    wrapper.appendChild(row);
    chatBox.appendChild(wrapper);
    chatBox.scrollTop = chatBox.scrollHeight;
}

function prependNewSessionCard(sessionId, title, timeLabel) {
    const list = document.getElementById('chat-session-list');
    if (!list) return;

    const emptyMsg = list.querySelector('p.text-center');
    if (emptyMsg) emptyMsg.remove();

    const card = document.createElement('div');
    card.className = 'chat-session-card p-3 rounded-2xl bg-ivory-50 border border-stone-200/80 flex items-center justify-between gap-2';
    card.innerHTML = `
        <button type="button" onclick="loadChatSession(${sessionId})" class="text-left flex-1 min-h-0 cursor-pointer">
            <p class="font-bold text-xs text-stone-800 truncate">${escapeHtml(title)}</p>
            <span class="text-[10px] text-stone-400">${escapeHtml(timeLabel)}</span>
        </button>
        <div class="flex items-center gap-1">
            <button type="button" onclick="toggleFavoriteSession(${sessionId}, this)" title="Favorit" class="px-2 py-1 text-xs rounded-lg hover:bg-white min-h-0 cursor-pointer">🤍</button>
            <button type="button" onclick="deleteChatSession(${sessionId}, this)" title="Hapus" class="px-2 py-1 text-xs rounded-lg hover:bg-red-50 text-red-500 min-h-0 cursor-pointer">🗑️</button>
        </div>
    `;
    list.prepend(card);

    const badge = document.getElementById('session-count-badge');
    if (badge) {
        const count = parseInt(badge.textContent, 10) || 0;
        badge.textContent = (count + 1) + ' sesi';
    }
}

function startNewChat() {
    document.getElementById('chat-session-id').value = '0';
    document.getElementById('chat-box').innerHTML = `
        <div class="text-center py-8 space-y-1">
            <h3 class="text-base font-extrabold text-stone-800">Sesi percakapan baru dimulai</h3>
            <p class="text-xs text-stone-500">Ceritakan apa saja yang ada di pikiranmu.</p>
        </div>
    `;
}

function quickChat(text) {
    const input = document.getElementById('chat-input');
    if (!input) return;
    input.value = text;
    document.getElementById('chat-form')?.dispatchEvent(new Event('submit'));
}

document.getElementById('chat-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (isSendingChat) return;

    const input     = document.getElementById('chat-input');
    const submitBtn = document.getElementById('btn-send');
    const message   = input.value.trim();
    if (!message) return;

    isSendingChat = true;
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-60');

    const welcome = document.getElementById('chat-welcome');
    if (welcome) welcome.classList.add('hidden');

    appendChatBubble('user', message);
    input.value = '';

    const chatBox  = document.getElementById('chat-box');
    const typingId = 'typing-' + Date.now();
    chatBox.insertAdjacentHTML('beforeend', `
        <div id="${typingId}" class="flex justify-start items-center gap-2.5">
            <img src="assets/sora_3d.jpg" alt="Sora" class="w-8 h-8 rounded-full object-cover border border-stone-200 bg-pink-100">
            <div class="bg-sage-50 border border-sage-100 text-sage-700 text-xs px-4 py-3 rounded-2xl rounded-bl-sm flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-sage-600 animate-bounce"></span>
                <span>Sora sedang merangkai balasan...</span>
            </div>
        </div>
    `);
    chatBox.scrollTop = chatBox.scrollHeight;

    try {
        const fd = new FormData();
        fd.append('action', 'send_chat');
        fd.append('message', message);
        fd.append('session_id', document.getElementById('chat-session-id').value);

        const res  = await fetch('api/handler.php', { method: 'POST', body: fd, cache: 'no-store' });
        const data = await res.json();

        document.getElementById(typingId)?.remove();

        if (data.status === 'success') {
            document.getElementById('chat-session-id').value = data.session_id;

            if (data.is_new_session) {
                prependNewSessionCard(data.session_id, data.session_title, data.session_time);
            }

            const quotaText = `${data.chat_quota}/${data.max_chat_quota}`;
            const hQuota = document.getElementById('header-quota');
            const sQuota = document.getElementById('sidebar-quota');
            if (hQuota) hQuota.textContent = quotaText;
            if (sQuota) sQuota.textContent = quotaText;

            syncProgressWithActivity(data.progress, data.is_new_session ? {
                category: 'chat',
                title: 'Melakukan chat dengan AI',
                xp: Number(data.progress?.xp_gained) || 10
            } : null);

            if (typeof window.trackDailyMission === 'function') {
                await window.trackDailyMission('chat_ai');
            }
            appendChatBubble('ai', data.ai_reply);
        } else {
            showToast(data.message || 'Gagal mengirim pesan.');
        }
    } catch (err) {
        console.error(err);
        document.getElementById(typingId)?.remove();
        showToast('Koneksi ke server terputus, silakan coba lagi.');
    } finally {
        isSendingChat = false;
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-60');
        input.focus();
    }
});

async function loadChatSession(sessionId) {
    const chatBox = document.getElementById('chat-box');
    chatBox.innerHTML = '<p class="text-xs text-stone-400 text-center py-4">Memuat riwayat percakapan...</p>';

    try {
        const res  = await fetch(`api/handler.php?action=load_session&session_id=${sessionId}`);
        const data = await res.json();

        chatBox.innerHTML = '';
        if (data.status === 'success') {
            data.messages.forEach(msg => {
                appendChatBubble(msg.sender, msg.message, msg.created_at || null);
            });
            document.getElementById('chat-session-id').value = sessionId;
        } else {
            chatBox.innerHTML = `<p class="text-xs text-red-500 text-center py-4">${escapeHtml(data.message)}</p>`;
        }
    } catch (err) {
        chatBox.innerHTML = '<p class="text-xs text-red-500 text-center py-4">Gagal memuat riwayat.</p>';
    }
}

async function toggleFavoriteSession(id, btnElement) {
    const fd = new FormData();
    fd.append('action', 'toggle_favorite');
    fd.append('session_id', id);

    try {
        const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status === 'success') {
            btnElement.textContent = data.is_favorite === 1 ? '💛' : '🤍';
        }
    } catch (err) {
        console.error('Gagal ubah favorit:', err);
    }
}

async function deleteChatSession(id, btnElement) {
    if (!confirm('Yakin ingin menghapus percakapan ini?')) return;

    const fd = new FormData();
    fd.append('action', 'delete_session');
    fd.append('session_id', id);

    try {
        const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.status === 'success') {
            const card = btnElement.closest('.chat-session-card');
            if (card) {
                card.style.transition = 'all 0.25s ease';
                card.style.opacity    = '0';
                card.style.transform  = 'scale(0.95)';
                setTimeout(() => {
                    card.remove();
                    const badge = document.getElementById('session-count-badge');
                    if (badge) {
                        const count = parseInt(badge.textContent, 10);
                        if (!isNaN(count) && count > 0) {
                            badge.textContent = (count - 1) + ' sesi';
                        }
                    }
                }, 250);
            }
            if (document.getElementById('chat-session-id').value == id) {
                startNewChat();
            }
            showToast('Percakapan dihapus.');
        } else {
            showToast(data.message || 'Gagal menghapus percakapan.');
        }
    } catch (err) {
        showToast('Koneksi ke server terputus.');
    }
}

// =====================================================================
// 2. SKRINING MANDIRI (PHQ-9 & GAD-7)
// =====================================================================
const questionsData = {
    'PHQ-9': [
        'Kurang berminat atau bergairah dalam melakukan apapun',
        'Merasa murung, sedih, atau putus asa',
        'Sulit tidur/mudah terbangun, atau terlalu banyak tidur',
        'Merasa lelah atau kurang bertenaga',
        'Kurang nafsu makan atau terlalu banyak makan',
        'Kurang percaya diri atau merasa mengecewakan diri sendiri',
        'Sulit berkonsentrasi pada sesuatu (misalnya membaca atau belajar)',
        'Bergerak/berbicara sangat lambat atau justru sangat gelisah',
        'Merasa lebih baik menyakiti diri sendiri (Jika ya, segera gunakan tombol Bantuan 119)'
    ],
    'GAD-7': [
        'Merasa gelisah, cemas, atau sangat tegang',
        'Tidak mampu menghentikan atau mengendalikan rasa khawatir',
        'Terlalu mengkhawatirkan berbagai hal yang berbeda',
        'Sulit untuk merasa santai',
        'Sangat gelisah sehingga sulit untuk duduk diam',
        'Menjadi mudah tersinggung atau lekas marah',
        'Merasa takut seolah-olah sesuatu yang buruk akan terjadi'
    ]
};

function switchScreeningForm(type) {
    const typeInput = document.getElementById('screening-type');
    const container = document.getElementById('screening-questions');
    if (!typeInput || !container) return;

    typeInput.value = type;
    document.getElementById('btn-phq9').className = type === 'PHQ-9'
        ? 'px-4 py-2 rounded-full text-xs font-bold bg-terracotta-500 text-white'
        : 'px-4 py-2 rounded-full text-xs font-bold bg-white text-stone-700 border border-stone-200';
    document.getElementById('btn-gad7').className = type === 'GAD-7'
        ? 'px-4 py-2 rounded-full text-xs font-bold bg-terracotta-500 text-white'
        : 'px-4 py-2 rounded-full text-xs font-bold bg-white text-stone-700 border border-stone-200';

    container.innerHTML = questionsData[type].map((q, idx) => `
        <div class="p-4 rounded-2xl bg-ivory-50 border border-ivory-200 space-y-2">
            <p class="text-xs font-bold text-stone-800">${idx + 1}. ${q}</p>
            <select name="q_${idx}" class="w-full sm:w-72 bg-white border border-stone-200 rounded-xl px-3 text-xs font-semibold">
                <option value="0">0 - Tidak pernah sama sekali</option>
                <option value="1">1 - Beberapa hari</option>
                <option value="2">2 - Lebih dari separuh waktu</option>
                <option value="3">3 - Hampir setiap hari</option>
            </select>
        </div>
    `).join('');
}
switchScreeningForm('PHQ-9');

document.getElementById('screening-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const selects = e.target.querySelectorAll('select');
    let total = 0;
    selects.forEach(s => total += parseInt(s.value, 10));

    const testType = document.getElementById('screening-type').value;
    const fd = new FormData();
    fd.append('action', 'save_screening');
    fd.append('test_type', testType);
    fd.append('total_score', total);

    const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.status === 'success') {
        showToast(data.message);
        syncProgressWithActivity(data.progress, {
            category: 'skrining',
            title: `Menyelesaikan Skrining ${data.test_type || testType}`,
            xp: Number(data.progress?.xp_gained) || 20
        });
        const box = document.getElementById('screening-result-box');
        box.classList.remove('hidden');
        document.getElementById('res-title').textContent = `Hasil ${data.test_type} • Total Skor: ${data.total_score}`;
        document.getElementById('res-label').textContent = `Kategori: ${data.severity_label}`;
    }
});

// =====================================================================
// 3. JURNAL & KOMUNITAS
// =====================================================================
document.getElementById('journal-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const titleVal = (e.target.querySelector('[name="title"]')?.value || '').trim();
    const fd = new FormData(e.target);
    fd.append('action', 'save_journal');
    const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.status === 'success') {
        if (typeof window.trackDailyMission === 'function') {
            await window.trackDailyMission('tulis_jurnal');
        }
        syncProgressWithActivity(data.progress, {
            category: 'jurnal',
            title: titleVal ? `Menulis Jurnal: ${titleVal}` : 'Menulis Jurnal',
            xp: Number(data.progress?.xp_gained) || 15
        });
        showToast(data.message);
        setTimeout(() => location.reload(), 900);
    }
});

document.getElementById('community-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    fd.append('action', 'post_community');
    const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.status === 'success') {
        showToast(data.message);
        setTimeout(() => location.reload(), 900);
    }
});

async function sendHug(postId, btn) {
    const fd = new FormData();
    fd.append('action', 'hug_post');
    fd.append('post_id', postId);
    const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.status === 'success') {
        btn.querySelector('.hug-num').textContent = data.hug_count;
    }
}

// =====================================================================
// 4. LATIHAN NAPAS 4-4-4
// =====================================================================
let breathTimer = null;

function updateBreathSecondUI(sec) {
    const countEl = document.getElementById('breath-countdown');
    if (countEl) {
        if (sec === null) {
            countEl.classList.add('hidden');
        } else {
            countEl.textContent = sec;
            countEl.classList.remove('hidden');
        }
    }

    document.querySelectorAll('#breath-dots [data-sec]').forEach(dot => {
        const dotSec = parseInt(dot.getAttribute('data-sec'), 10);
        if (sec !== null && dotSec === sec) {
            dot.className = 'w-6 h-6 rounded-full bg-terracotta-500 text-white scale-110 shadow-xs flex items-center justify-center transition';
        } else {
            dot.className = 'w-6 h-6 rounded-full bg-ivory-100 text-stone-400 flex items-center justify-center transition';
        }
    });
}

function toggleBreathingGame() {
    const btn     = document.getElementById('breath-btn');
    const circle  = document.getElementById('breath-circle');
    const phaseEl = document.getElementById('breath-phase');
    const inst    = document.getElementById('breath-instruction');

    if (breathTimer) {
        clearInterval(breathTimer);
        breathTimer = null;
        btn.textContent = 'Mulai Latihan Napas';
        phaseEl.textContent = 'Siap?';
        circle.style.transitionDuration = '600ms';
        circle.style.transform = 'scale(1)';
        updateBreathSecondUI(null);
        inst.textContent = 'Ikuti irama lingkaran untuk menurunkan detak jantung saat tegang.';
        return;
    }

    btn.textContent = 'Hentikan';
    let step = 0;
    let secondsLeft = 4;

    const steps = [
        { t: 'Tarik Napas', s: 'scale(1.22)', d: 'Tarik napas pelan lewat hidung...' },
        { t: 'Tahan',       s: 'scale(1.22)', d: 'Tahan lembut di dada...' },
        { t: 'Hembuskan',   s: 'scale(0.92)', d: 'Lepaskan semua ketegangan lewat mulut...' }
    ];

    const applyPhase = () => {
        const cur = steps[step % 3];
        phaseEl.textContent = cur.t;
        circle.style.transitionDuration = '3800ms';
        circle.style.transform = cur.s;
        inst.textContent = cur.d;
        updateBreathSecondUI(secondsLeft);
    };

    applyPhase();

    breathTimer = setInterval(() => {
        secondsLeft--;
        if (secondsLeft < 1) {
            step++;
            secondsLeft = 4;
            applyPhase();
        } else {
            updateBreathSecondUI(secondsLeft);
        }
    }, 1000);
}