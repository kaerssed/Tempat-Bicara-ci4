const playlistTracks  = window.APP_CONFIG.playlistTracks || [];
const audioEl         = document.getElementById('audio-player');
const bottomPlayerBar = document.getElementById('bottom-music-bar');
const seekSlider      = document.getElementById('player-seek-slider');
const volumeSlider    = document.getElementById('player-volume-slider');
const missionWrapper  = document.getElementById('daily-mission-wrapper');

let currentTrackIndex = -1;
let isShuffleOn       = false;
let isRepeatOn        = false;
let isSeeking         = false;

function formatSeconds(sec) {
    if (!isFinite(sec) || sec < 0) return '0:00';
    const m = Math.floor(sec / 60);
    const s = Math.floor(sec % 60);
    return `${m}:${s < 10 ? '0' : ''}${s}`;
}

function updateSliderFill(sliderEl, percent) {
    if (!sliderEl) return;
    const pct = Math.max(0, Math.min(100, percent));
    sliderEl.style.background = `linear-gradient(to right, var(--primary, #D95D39) 0%, var(--primary, #D95D39) ${pct}%, #E5E7EB ${pct}%, #E5E7EB 100%)`;
}

function syncMissionOffsetWithPlayer(playerVisible) {
    if (!missionWrapper) return;
    if (playerVisible) {
        missionWrapper.classList.remove('bottom-20', 'md:bottom-6');
        missionWrapper.classList.add('bottom-44', 'md:bottom-24');
    } else {
        missionWrapper.classList.remove('bottom-44', 'md:bottom-24');
        missionWrapper.classList.add('bottom-20', 'md:bottom-6');
    }
}

function updatePlayerPlayStateUI(isPlaying) {
    const pauseIcon = document.getElementById('icon-player-pause');
    const playIcon  = document.getElementById('icon-player-play');

    if (isPlaying) {
        pauseIcon.classList.remove('hidden');
        playIcon.classList.add('hidden');
    } else {
        pauseIcon.classList.add('hidden');
        playIcon.classList.remove('hidden');
    }

    document.querySelectorAll('.music-track-card').forEach((card, idx) => {
        const btn = document.getElementById(`music-card-btn-${idx}`);
        if (idx === currentTrackIndex) {
            card.classList.add('border-terracotta-500', 'bg-terracotta-50/40');
            if (btn) btn.textContent = isPlaying ? '❚❚' : '▶';
        } else {
            card.classList.remove('border-terracotta-500', 'bg-terracotta-50/40');
            if (btn) btn.textContent = '▶';
        }
    });
}

function playTrackByIndex(index, countMission = true) {
    if (!playlistTracks || playlistTracks.length === 0) {
        showToast('Daftar musik belum tersedia.');
        return;
    }
    const safeIdx = ((index % playlistTracks.length) + playlistTracks.length) % playlistTracks.length;
    const track   = playlistTracks[safeIdx];
    currentTrackIndex = safeIdx;

    document.getElementById('player-cover-img').src              = track.cover;
    document.getElementById('player-track-title').textContent    = track.title;
    document.getElementById('player-track-category').textContent = track.category;
    document.getElementById('player-track-artist').textContent   = track.artist;
    document.getElementById('player-source-link').href           = track.sourceUrl || '#';
    document.getElementById('player-current-time').textContent   = '0:00';
    document.getElementById('player-total-time').textContent     = track.duration || '0:00';

    seekSlider.value = 0;
    updateSliderFill(seekSlider, 0);

    bottomPlayerBar.classList.remove('hidden');
    syncMissionOffsetWithPlayer(true);

    audioEl.src = track.audio_url;
    audioEl.play().then(() => {
        updatePlayerPlayStateUI(true);
    }).catch(() => {
        updatePlayerPlayStateUI(false);
    });

    if (countMission) {
        trackDailyMission('dengar_musik');
    }
}

function togglePlayPause() {
    if (currentTrackIndex === -1 && playlistTracks.length > 0) {
        playTrackByIndex(0);
        return;
    }
    if (audioEl.paused) {
        audioEl.play();
    } else {
        audioEl.pause();
    }
}

function playNextTrack() {
    if (!playlistTracks.length) return;
    if (isShuffleOn && playlistTracks.length > 1) {
        let nextIdx = currentTrackIndex;
        while (nextIdx === currentTrackIndex) {
            nextIdx = Math.floor(Math.random() * playlistTracks.length);
        }
        playTrackByIndex(nextIdx);
    } else {
        playTrackByIndex(currentTrackIndex + 1);
    }
}

function playPrevTrack() {
    if (!playlistTracks.length) return;
    if (audioEl.currentTime > 4) {
        audioEl.currentTime = 0;
    } else {
        playTrackByIndex(currentTrackIndex - 1);
    }
}

function toggleShuffle() {
    isShuffleOn = !isShuffleOn;
    const btn = document.getElementById('btn-player-shuffle');
    if (isShuffleOn) {
        btn.classList.remove('text-stone-500');
        btn.classList.add('text-terracotta-500', 'bg-terracotta-50');
        showToast('Mode acak aktif');
    } else {
        btn.classList.remove('text-terracotta-500', 'bg-terracotta-50');
        btn.classList.add('text-stone-500');
        showToast('Mode acak nonaktif');
    }
}

function toggleRepeat() {
    isRepeatOn = !isRepeatOn;
    audioEl.loop = isRepeatOn;
    const btn = document.getElementById('btn-player-repeat');
    if (isRepeatOn) {
        btn.classList.remove('text-stone-500');
        btn.classList.add('text-terracotta-500', 'bg-terracotta-50');
        showToast('Ulangi lagu ini aktif');
    } else {
        btn.classList.remove('text-terracotta-500', 'bg-terracotta-50');
        btn.classList.add('text-stone-500');
        showToast('Ulangi lagu nonaktif');
    }
}

function toggleMute() {
    audioEl.muted = !audioEl.muted;
    document.getElementById('icon-vol-on').classList.toggle('hidden', audioEl.muted);
    document.getElementById('icon-vol-off').classList.toggle('hidden', !audioEl.muted);
    updateSliderFill(volumeSlider, audioEl.muted ? 0 : audioEl.volume * 100);
}

function closeBottomPlayer() {
    audioEl.pause();
    audioEl.currentTime = 0;
    bottomPlayerBar.classList.add('hidden');
    syncMissionOffsetWithPlayer(false);
    updatePlayerPlayStateUI(false);
}

function showLicenseNotice() {
    showToast('Lisensi Creative Commons Attribution (CC BY) — Musik Relaksasi Bebas Royalti.');
}

// Event Listeners Audio & Slider
if (audioEl) {
    audioEl.volume = 0.75;
    updateSliderFill(volumeSlider, 75);

    audioEl.addEventListener('play', () => updatePlayerPlayStateUI(true));
    audioEl.addEventListener('pause', () => updatePlayerPlayStateUI(false));
    audioEl.addEventListener('loadedmetadata', () => {
        if (isFinite(audioEl.duration)) {
            document.getElementById('player-total-time').textContent = formatSeconds(audioEl.duration);
        }
    });
    audioEl.addEventListener('timeupdate', () => {
        if (isSeeking || !isFinite(audioEl.duration) || audioEl.duration <= 0) return;
        const pct = (audioEl.currentTime / audioEl.duration) * 100;
        seekSlider.value = pct;
        updateSliderFill(seekSlider, pct);
        document.getElementById('player-current-time').textContent = formatSeconds(audioEl.currentTime);
    });
    audioEl.addEventListener('ended', () => {
        if (!isRepeatOn) playNextTrack();
    });
}

seekSlider?.addEventListener('input', () => {
    isSeeking = true;
    const pct = parseFloat(seekSlider.value);
    updateSliderFill(seekSlider, pct);
    if (isFinite(audioEl.duration)) {
        document.getElementById('player-current-time').textContent = formatSeconds((pct / 100) * audioEl.duration);
    }
});

seekSlider?.addEventListener('change', () => {
    if (isFinite(audioEl.duration)) {
        audioEl.currentTime = (parseFloat(seekSlider.value) / 100) * audioEl.duration;
    }
    isSeeking = false;
});

volumeSlider?.addEventListener('input', () => {
    const val = parseInt(volumeSlider.value, 10);
    audioEl.muted  = val === 0;
    audioEl.volume = val / 100;
    document.getElementById('icon-vol-on').classList.toggle('hidden', audioEl.muted);
    document.getElementById('icon-vol-off').classList.toggle('hidden', !audioEl.muted);
    updateSliderFill(volumeSlider, val);
});